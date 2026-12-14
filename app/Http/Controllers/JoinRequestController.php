<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JoinRequest;
use App\Models\Notification;
use App\Models\Post;
use App\Models\RequirementFile;
use App\Models\StoredFile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Throwable;

class JoinRequestController extends Controller
{
    /**
     * Show the application form for applying to another student's post.
     */
    public function create(Request $request, Post $post): View|RedirectResponse
    {
        /** @var Account $account */
        $account = $request->user();

        if ($redirect = $this->ensureEligibleToApply($account, $post)) {
            return $redirect;
        }

        $post->load(['account:account_id,full_name,university', 'category:category_id,category_name']);

        return view('posts.apply', [
            'post' => $post,
            'account' => $account,
        ]);
    }

    /**
     * Store a new join request along with its uploaded requirement file.
     */
    public function store(Request $request, Post $post): RedirectResponse
    {
        /** @var Account $account */
        $account = $request->user();

        if ($redirect = $this->ensureEligibleToApply($account, $post)) {
            return $redirect;
        }

        $request->validate(
            [
                'requirement_file' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            ],
            [
                'requirement_file.required' => 'Semua kolom wajib diisi, termasuk file persyaratan.',
                'requirement_file.file' => 'File persyaratan tidak valid.',
                'requirement_file.mimes' => 'Format file persyaratan harus PDF, DOC, DOCX, JPG, atau PNG.',
                'requirement_file.max' => 'Ukuran file persyaratan maksimal 5 MB.',
            ]
        );

        $file = $request->file('requirement_file');
        $storedPath = StoredFile::storeUploaded($file, 'requirements', 'local');

        if (! $storedPath) {
            return back()->with('error', 'File persyaratan gagal diunggah. Silakan coba lagi.');
        }

        $blockedReason = null;

        try {
            DB::transaction(function () use ($account, $post, $file, $storedPath, &$blockedReason): void {
                $lockedPost = Post::query()
                    ->where('post_id', $post->post_id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedPost || $lockedPost->post_status !== 'active' || $lockedPost->remainingSlots() <= 0) {
                    $blockedReason = 'closed';

                    return;
                }

                $alreadyApplied = JoinRequest::query()
                    ->where('post_id', $lockedPost->post_id)
                    ->where('account_id', $account->account_id)
                    ->exists();

                if ($alreadyApplied) {
                    $blockedReason = 'duplicate';

                    return;
                }

                $joinRequest = JoinRequest::create([
                    'account_id' => $account->account_id,
                    'post_id' => $lockedPost->post_id,
                    'request_date' => now(),
                    'request_status' => 'pending',
                ]);

                RequirementFile::create([
                    'request_id' => $joinRequest->request_id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientOriginalExtension(),
                    'file_location' => $storedPath,
                    'upload_date' => now(),
                ]);

                Notification::create([
                    'account_id' => $lockedPost->account_id,
                    'message' => "Permintaan bergabung baru dari {$account->full_name} untuk postingan \"{$lockedPost->title}\".",
                    'time_created' => now(),
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            StoredFile::deletePath($storedPath, ['local']);

            return redirect()
                ->route('posts.show', $post->post_id)
                ->with('info', 'Kamu sudah mengirim permintaan untuk postingan ini.');
        } catch (Throwable $exception) {
            StoredFile::deletePath($storedPath, ['local']);
            report($exception);

            return back()->with('error', 'Permintaan bergabung gagal disimpan. Silakan coba lagi.');
        }

        if ($blockedReason !== null) {
            StoredFile::deletePath($storedPath, ['local']);

            return $blockedReason === 'duplicate'
                ? redirect()->route('posts.show', $post->post_id)->with('info', 'Kamu sudah mengirim permintaan untuk postingan ini.')
                : redirect()->route('posts.show', $post->post_id)->with('error', 'Postingan ini sudah tidak menerima permintaan bergabung.');
        }

        return redirect()
            ->route('home')
            ->with('success', 'Permintaan bergabung berhasil dikirim.');
    }

    /**
     * Display incoming join requests for posts owned by the authenticated user.
     */
    public function index(Request $request): View
    {
        /** @var Account $account */
        $account = $request->user();
        $postId = $request->integer('post_id');
        $filteredPost = null;

        if ($postId > 0) {
            $filteredPost = Post::query()
                ->withCount('acceptedJoinRequests')
                ->where('post_id', $postId)
                ->where('account_id', $account->account_id)
                ->first();
        }

        $joinRequests = JoinRequest::with([
            'account',
            'post' => fn ($query) => $query->withCount('acceptedJoinRequests'),
            'requirementFile',
        ])
            ->whereHas('post', fn (Builder $query) => $query->where('account_id', $account->account_id))
            ->when($postId > 0, fn (Builder $query) => $query->where('post_id', $postId))
            ->orderByDesc('request_date')
            ->get();

        $pendingRequests = $joinRequests->where('request_status', 'pending');
        $reviewedRequests = $joinRequests->whereIn('request_status', ['accepted', 'declined']);

        StoredFile::preloadPaths([
            $account->profile_photo,
            ...$joinRequests->pluck('account.profile_photo')->all(),
        ]);

        return view('posts.join-requests', [
            'joinRequests' => $joinRequests,
            'pendingRequests' => $pendingRequests,
            'reviewedRequests' => $reviewedRequests,
            'totalApplicants' => $joinRequests->count(),
            'filteredPost' => $filteredPost,
        ]);
    }

    /**
     * Accept or decline a join request owned by the authenticated post author.
     */
    public function updateStatus(Request $request, JoinRequest $joinRequest): RedirectResponse
    {
        $joinRequest->loadMissing(['post', 'account']);

        abort_unless(
            $joinRequest->post && (int) $joinRequest->post->account_id === (int) $request->user()->account_id,
            403
        );

        $validated = $request->validate([
            'request_status' => [
                'required',
                'in:accepted,declined',
            ],
        ]);

        if ($joinRequest->request_status !== 'pending') {
            return back()->with(
                'error',
                'Permintaan ini sudah ditinjau.'
            );
        }

        $status = $validated['request_status'];
        $quotaFull = false;
        $alreadyReviewed = false;

        DB::transaction(function () use ($joinRequest, $status, &$quotaFull, &$alreadyReviewed): void {
            /** @var Post $lockedPost */
            $lockedPost = Post::query()
                ->where('post_id', $joinRequest->post_id)
                ->lockForUpdate()
                ->firstOrFail();

            $freshRequest = JoinRequest::query()
                ->where('request_id', $joinRequest->request_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($freshRequest->request_status !== 'pending') {
                $alreadyReviewed = true;

                return;
            }

            if ($status === 'accepted') {
                $acceptedCount = JoinRequest::query()
                    ->where('post_id', $lockedPost->post_id)
                    ->where('request_status', 'accepted')
                    ->count();

                if ($acceptedCount >= $lockedPost->neededMembers()) {
                    $quotaFull = true;

                    return;
                }
            }

            $freshRequest->update([
                'request_status' => $status,
            ]);

            if ($status === 'accepted') {
                $newAcceptedCount = JoinRequest::query()
                    ->where('post_id', $lockedPost->post_id)
                    ->where('request_status', 'accepted')
                    ->count();

                if ($newAcceptedCount >= $lockedPost->neededMembers() && $lockedPost->post_status === 'active') {
                    $lockedPost->post_status = 'closed';
                    $lockedPost->save();
                }
            }

            $statusLabel = $status === 'accepted' ? 'diterima' : 'ditolak';

            Notification::create([
                'account_id' => $freshRequest->account_id,
                'message' => "Permintaan bergabung kamu pada postingan \"{$lockedPost->title}\" telah {$statusLabel}.",
                'time_created' => now(),
            ]);
        });

        if ($alreadyReviewed) {
            return back()->with('error', 'Permintaan ini sudah ditinjau.');
        }

        if ($quotaFull) {
            return back()->with('error', 'Kuota anggota untuk postingan ini sudah penuh.');
        }

        $flashMessage = $status === 'accepted'
            ? 'Permintaan bergabung berhasil diterima.'
            : 'Permintaan bergabung berhasil ditolak.';

        $postId = $request->integer('post_id');

        return redirect()
            ->route('join-requests.index', $postId > 0 ? ['post_id' => $postId] : [])
            ->with('success', $flashMessage);
    }

    /**
     * Allow the post owner or applicant to view/download the uploaded requirement file.
     */
    public function downloadFile(Request $request, JoinRequest $joinRequest): BinaryFileResponse|Response
    {
        $joinRequest->loadMissing(['post', 'requirementFile']);

        $currentAccountId = (int) $request->user()->account_id;
        $ownerId = (int) ($joinRequest->post?->account_id ?? 0);
        $applicantId = (int) $joinRequest->account_id;

        abort_unless(in_array($currentAccountId, [$ownerId, $applicantId], true), 403);

        $file = $joinRequest->requirementFile;
        abort_unless($file && filled($file->file_location), 404);

        $originalName = basename((string) $file->file_name) ?: 'attachment';
        $asciiFallback = trim((string) preg_replace('/[^A-Za-z0-9._-]+/', '_', Str::ascii($originalName)), '._');

        if ($asciiFallback === '') {
            $asciiFallback = 'attachment';
        }

        $response = StoredFile::toResponse($file->file_location, ['local'], [
            'Content-Disposition' => HeaderUtils::makeDisposition(
                HeaderUtils::DISPOSITION_INLINE,
                $originalName,
                $asciiFallback
            ),
        ]);

        abort_unless($response !== null, 404);

        return $response;
    }

    /**
     * Validate that the authenticated student can apply to the target post.
     */
    private function ensureEligibleToApply(Account $account, Post $post): ?RedirectResponse
    {
        if ((int) $post->account_id === (int) $account->account_id) {
            return redirect()
                ->route('posts.show', $post->post_id)
                ->with('error', 'Kamu tidak dapat bergabung ke postinganmu sendiri.');
        }

        if ($post->post_status !== 'active' || $post->remainingSlots() <= 0) {
            return redirect()
                ->route('posts.show', $post->post_id)
                ->with('error', 'Postingan ini sudah tidak menerima permintaan bergabung.');
        }

        $alreadyApplied = JoinRequest::query()
            ->where('post_id', $post->post_id)
            ->where('account_id', $account->account_id)
            ->exists();

        if ($alreadyApplied) {
            return redirect()
                ->route('posts.show', $post->post_id)
                ->with('info', 'Kamu sudah mengirim permintaan untuk postingan ini.');
        }

        return null;
    }
}
