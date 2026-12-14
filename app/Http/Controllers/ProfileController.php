<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Post;
use App\Models\StoredFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class ProfileController extends Controller
{
    /**
     * Display the authenticated user's own profile page.
     */
    public function show(Request $request): View
    {
        /** @var Account $account */
        $account = $request->user();

        return $this->renderProfile($account, isOwnProfile: true);
    }

    /**
     * Display another verified member's profile page.
     */
    public function showMember(Request $request, Account $account): View
    {
        /** @var Account $viewer */
        $viewer = $request->user();
        $isOwnProfile = (int) $viewer->account_id === (int) $account->account_id;

        abort_unless($this->canViewProfile($viewer, $account), 404);

        return $this->renderProfile($account, isOwnProfile: $isOwnProfile);
    }

    /**
     * Update the authenticated user's LinkedIn profile URL.
     */
    public function updateLinkedin(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'linkedin_url' => [
                    'nullable',
                    'string',
                    'max:2048',
                    'url',
                    function ($attribute, $value, $fail) {
                        if (! filled($value)) {
                            return;
                        }

                        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
                        $host = strtolower((string) parse_url($value, PHP_URL_HOST));
                        $path = (string) parse_url($value, PHP_URL_PATH);

                        if (
                            $scheme !== 'https' ||
                            ! in_array($host, ['linkedin.com', 'www.linkedin.com'], true) ||
                            ! preg_match('#^/in/[^/]+/?$#i', $path)
                        ) {
                            $fail('Masukkan URL profil LinkedIn yang valid.');
                        }
                    },
                ],
            ],
            [
                'linkedin_url.url' => 'Masukkan URL LinkedIn lengkap.',
                'linkedin_url.max' => 'URL LinkedIn maksimal 2048 karakter.',
            ]
        );

        /** @var Account $account */
        $account = $request->user();

        $account->linkedin_url = $validated['linkedin_url'] ?? null;
        $account->save();

        return to_route('profile.show')->with(
            'success',
            filled($account->linkedin_url)
                ? 'Tautan LinkedIn berhasil diperbarui!'
                : 'Tautan LinkedIn berhasil dihapus.'
        );
    }

    /**
     * Upload or replace the authenticated user's profile photo.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate(
            [
                'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'profile_photo.required' => 'Pilih foto profil terlebih dahulu.',
                'profile_photo.image' => 'File yang diunggah harus berupa gambar.',
                'profile_photo.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
                'profile_photo.max' => 'Ukuran foto profil maksimal 2 MB.',
            ]
        );

        /** @var Account $account */
        $account = $request->user();
        $oldPath = $account->profile_photo;
        $newPath = StoredFile::storeUploaded($request->file('profile_photo'), 'avatars', 'public');

        if (! $newPath) {
            return back()->with('error', 'Foto profil gagal diunggah. Silakan coba lagi.');
        }

        try {
            $account->profile_photo = $newPath;
            $account->save();
        } catch (Throwable $exception) {
            StoredFile::deletePath($newPath, ['public']);
            report($exception);

            return back()->with('error', 'Foto profil gagal disimpan. Silakan coba lagi.');
        }

        if (filled($oldPath) && $oldPath !== $newPath) {
            StoredFile::deletePath($oldPath, ['public', 'local']);
        }

        return to_route('profile.show')->with('success', 'Foto profil berhasil diperbarui!');
    }

    /**
     * Remove the authenticated user's profile photo and revert to initials.
     */
    public function destroyPhoto(Request $request): RedirectResponse
    {
        /** @var Account $account */
        $account = $request->user();
        $oldPath = $account->profile_photo;

        if (! filled($oldPath)) {
            return to_route('profile.show');
        }

        $account->profile_photo = null;
        $account->save();

        StoredFile::deletePath($oldPath, ['public', 'local']);

        return to_route('profile.show')->with('success', 'Foto profil berhasil dihapus.');
    }

    /**
     * Stream an account's profile photo from local or shared database storage.
     */
    public function photo(Request $request, Account $account): BinaryFileResponse|Response
    {
        /** @var Account $viewer */
        $viewer = $request->user();

        abort_unless($this->canViewProfile($viewer, $account), 404);

        $response = StoredFile::toResponse($account->profile_photo, ['public', 'local'], [
            'Cache-Control' => 'public, max-age=3600',
        ]);

        abort_unless($response !== null, 404);

        return $response;
    }

    /**
     * Determine whether the authenticated viewer may access the target profile and its photo.
     */
    private function canViewProfile(Account $viewer, Account $target): bool
    {
        return (int) $viewer->account_id === (int) $target->account_id
            || $viewer->isAdmin()
            || ($target->isApprovedByAdmin() && ! $target->isAdmin());
    }

    /**
     * Load profile statistics and posts, then render the shared profile view.
     */
    private function renderProfile(Account $account, bool $isOwnProfile): View
    {
        $postsQuery = $account->posts()
            ->with([
                'category:category_id,category_name',
                'acceptedJoinRequests.account:account_id,full_name,profile_photo',
            ])
            ->orderByDesc('date_created')
            ->orderByDesc('post_id');

        if (! $isOwnProfile) {
            $postsQuery->where('post_status', 'active');
        }

        $posts = $postsQuery->get();
        $totalPostsCount = $account->posts()->count();
        $activePostsCount = $isOwnProfile
            ? $posts->where('post_status', 'active')->count()
            : $posts->count();

        StoredFile::preloadPaths([
            auth()->user()?->profile_photo,
            $account->profile_photo,
            ...$posts->pluck('poster')->all(),
            ...$posts->flatMap(fn (Post $post) => $post->acceptedJoinRequests->pluck('account.profile_photo'))->all(),
        ]);

        return view('profile.show', [
            'account' => $account,
            'isOwnProfile' => $isOwnProfile,
            'posts' => $posts,
            'totalPostsCount' => $totalPostsCount,
            'activePostsCount' => $activePostsCount,
        ]);
    }
}
