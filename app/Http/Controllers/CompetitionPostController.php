<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\JoinRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class CompetitionPostController extends Controller
{
    /**
     * Get the currently authenticated account.
     */
    private function authenticatedAccount(): Account
    {
        $account = Auth::user();

        abort_unless($account instanceof Account, 401);

        return $account;
    }

    /**
     * Display posts created by the authenticated account.
     */
    public function index(): View
    {
        $account = $this->authenticatedAccount();

        $posts = Post::with('category')
            ->where('account_id', $account->account_id)
            ->orderByDesc('date_created')
            ->get();

        return view('posts.my-posts', [
            'posts' => $posts,
        ]);
    }

    /**
     * Display full details of a competition post.
     */
    public function show(int $id): View
    {
        $account = $this->authenticatedAccount();

        $post = Post::with([
            'account:account_id,full_name,university,email',
            'category:category_id,category_name',
        ])
            ->withCount('joinRequests')
            ->findOrFail($id);

        $isOwner = (int) $post->account_id === (int) $account->account_id;

        $existingRequest = $isOwner
            ? null
            : JoinRequest::where('post_id', $post->post_id)
                ->where('account_id', $account->account_id)
                ->first();

        return view('posts.show', [
            'post' => $post,
            'isOwner' => $isOwner,
            'existingRequest' => $existingRequest,
        ]);
    }

    /**
     * Stream the uploaded competition poster directly from storage without requiring public/storage symlinks.
     */
    public function poster(Post $post): BinaryFileResponse
    {
        $path = $post->resolvePosterPath();

        abort_unless($path !== null, 404);

        return response()->file($path, [
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Delete a competition post owned by the authenticated account.
     */
    public function destroy(int $id): RedirectResponse
    {
        $account = $this->authenticatedAccount();

        $post = Post::where('post_id', $id)
            ->where('account_id', $account->account_id)
            ->firstOrFail();

        $post->deleteWithRelations();

        return redirect()
            ->route('posts.index')
            ->with('success', 'Postingan berhasil dihapus.');
    }

    /**
     * Display the edit status page of a specific post.
     */
    public function edit(int $id): View
    {
        $account = $this->authenticatedAccount();

        $post = Post::with('category')
            ->where('post_id', $id)
            ->where('account_id', $account->account_id)
            ->firstOrFail();

        return view('posts.edit-post-status', [
            'post' => $post,
        ]);
    }

    /**
     * Update the status of a post.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,closed,completed'],
        ]);

        $account = $this->authenticatedAccount();

        $post = Post::where('post_id', $id)
            ->where('account_id', $account->account_id)
            ->firstOrFail();

        $post->post_status = $validated['status'];

        if ($validated['status'] === 'completed') {
            $post->status_change_time = now();
            $post->deletion_schedule = now()->addDays(2);
        } else {
            $post->status_change_time = null;
            $post->deletion_schedule = null;
        }

        $post->save();

        return redirect()
            ->route('posts.index')
            ->with('success', 'Status successfully updated');
    }

    /**
     * Display the Create Competition Post page.
     */
    public function create(): View
    {
        $this->authenticatedAccount();

        $categories = Category::query()
            ->orderBy('category_name')
            ->get();

        return view('posts.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a new competition post.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'title' => ['required', 'string', 'max:255'],
                'category_id' => [
                    'required',
                    'integer',
                    'exists:categories,category_id',
                ],
                'description' => ['required', 'string'],
                'poster' => [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                ],
                'member_criteria' => ['nullable', 'string'],
            ],
            [
                'title.required' => 'Competition title wajib diisi.',
                'title.max' => 'Competition title maksimal 255 karakter.',
                'category_id.required' => 'Silakan pilih kategori kompetisi.',
                'category_id.exists' => 'Kategori yang dipilih tidak tersedia.',
                'description.required' => 'Competition description wajib diisi.',
                'poster.required' => 'Poster kompetisi wajib diunggah.',
                'poster.image' => 'File poster harus berupa gambar.',
                'poster.mimes' => 'Format poster harus JPG, JPEG, PNG, atau WEBP.',
                'poster.max' => 'Ukuran poster maksimal 2 MB.',
            ]
        );

        // Get the currently logged-in account.
        $account = $this->authenticatedAccount();

        // Upload the competition poster.
        $posterPath = $request->file('poster')->store('posters', 'public');

        if (! $posterPath) {
            return back()
                ->withInput($request->except('poster'))
                ->with('error', 'Poster gagal diunggah. Silakan coba lagi.');
        }

        try {
            $post = DB::transaction(function () use ($validated, $posterPath, $account): Post {
                return Post::create([
                    'account_id' => $account->account_id,
                    'category_id' => $validated['category_id'],
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'poster' => $posterPath,
                    'member_criteria' => $validated['member_criteria'] ?? null,
                    'post_status' => 'active',
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($posterPath);

            report($exception);

            return back()
                ->withInput($request->except('poster'))
                ->with('error', 'Postingan gagal disimpan. Silakan coba lagi.');
        }

        return redirect()
            ->route('posts.show', $post->post_id)
            ->with('success', 'Competition post berhasil dipublikasikan!');
    }
}
