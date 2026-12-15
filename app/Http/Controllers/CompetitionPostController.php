<?php

namespace App\Http\Controllers;
// import class dan dependencies
use App\Models\Account;
use App\Models\Category;
use App\Models\JoinRequest;
use App\Models\Post;
use App\Models\StoredFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

        abort_unless($account instanceof Account, 401);// jika akun tidak ditemukan, hentikan eksekusi dan kembalikan respons 401 Unauthorized

        return $account;
    }

    /**
     * Display posts created by the authenticated account.
     */
    public function index(): View
    {
        $account = $this->authenticatedAccount();

        $posts = Post::with([
            'category',
            'acceptedJoinRequests.account:account_id,full_name,profile_photo',
        ])
            ->where('account_id', $account->account_id)
            ->orderByDesc('date_created')
            ->get();

        StoredFile::preloadPaths([
            $account->profile_photo,
            ...$posts->pluck('poster')->all(),
            ...$posts->flatMap(fn (Post $post) => $post->acceptedJoinRequests->pluck('account.profile_photo'))->all(),
        ]);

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
        // ambil data postingan berdasarkan id yang diberikan, termasuk relasi dengan akun, kategori, dan permintaan bergabung yang diterima
        $post = Post::with([
            'account:account_id,full_name,university,email,profile_photo',
            'category:category_id,category_name',
            'acceptedJoinRequests.account:account_id,full_name,university,profile_photo',
        ])
            ->withCount('joinRequests')
            ->findOrFail($id);

        $isOwner = (int) $post->account_id === (int) $account->account_id;// periksa apakah akun yang sedang login adalah pemilik postingan
        // jika bukan pemilik, periksa apakah akun sudah mengirim permintaan bergabung untuk postingan ini
        $existingRequest = $isOwner
            ? null
            : JoinRequest::where('post_id', $post->post_id)
                ->where('account_id', $account->account_id)
                ->first();

        StoredFile::preloadPaths([
            $account->profile_photo,
            $post->poster,
            $post->account?->profile_photo,
            ...$post->acceptedJoinRequests->pluck('account.profile_photo')->all(),
        ]);

        return view('posts.show', [
            'post' => $post,
            'isOwner' => $isOwner,
            'existingRequest' => $existingRequest,
        ]);
    }

    /**
     * Stream the uploaded competition poster from local or shared database storage.
     */
    public function poster(Post $post): BinaryFileResponse|Response
    {
        $response = StoredFile::toResponse($post->poster, ['public', 'local'], [
            'Cache-Control' => 'public, max-age=3600',
        ]);

        abort_unless($response !== null, 404);

        return $response;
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
/**
 * Display the edit page of a specific post.
 */
    public function edit(int $id): View
    {
        $account = $this->authenticatedAccount();

        $post = Post::with('category')
            ->where('post_id', $id)
            ->where('account_id', $account->account_id)
            ->firstOrFail();

        $categories = Category::query()
            ->orderBy('category_name')
            ->get();

        StoredFile::preloadPaths([$post->poster]);

        return view('posts.edit-post-status', [
            'post' => $post,
            'categories' => $categories,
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

        if ($validated['status'] === 'active' && $post->remainingSlots() <= 0) {
            return back()
                ->withErrors(['status' => 'Kuota anggota postingan ini sudah penuh sehingga status tidak dapat dibuka kembali ke Masih Mencari.'])
                ->withInput();
        }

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
            ->with('success', 'Status berhasil diperbarui.');
    }

    /**
 * Update all information of an existing competition post.
 */
    public function update(Request $request, int $id): RedirectResponse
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
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                ],
                'needed_members' => ['required', 'integer', 'min:1', 'max:10'],
                'member_criteria' => ['nullable', 'string'],
                'status' => ['required', 'in:active,closed,completed'],
            ],
            [
                'title.required' => 'Judul kompetisi wajib diisi.',
                'title.max' => 'Judul kompetisi maksimal 255 karakter.',
                'category_id.required' => 'Silakan pilih kategori kompetisi.',
                'category_id.exists' => 'Kategori yang dipilih tidak tersedia.',
                'description.required' => 'Deskripsi kompetisi wajib diisi.',
                'poster.image' => 'File poster harus berupa gambar.',
                'poster.mimes' => 'Format poster harus JPG, JPEG, PNG, atau WEBP.',
                'poster.max' => 'Ukuran poster maksimal 2 MB.',
                'needed_members.required' => 'Jumlah anggota yang dibutuhkan wajib diisi.',
                'needed_members.integer' => 'Jumlah anggota harus berupa angka bulat.',
                'needed_members.min' => 'Minimal membutuhkan 1 anggota tim.',
                'needed_members.max' => 'Maksimal 10 anggota tim per postingan.',
                'status.required' => 'Silakan pilih status postingan.',
                'status.in' => 'Status postingan tidak valid.',
            ]
        );

        $account = $this->authenticatedAccount();

        $post = Post::where('post_id', $id)
            ->where('account_id', $account->account_id)
            ->firstOrFail();

        if (
            $validated['status'] === 'active'
            && $post->post_status !== 'active'
            && $post->remainingSlots() <= 0
        ) {
            return back()
                ->withErrors([
                    'status' => 'Kuota anggota postingan ini sudah penuh sehingga status tidak dapat dibuka kembali ke Masih Mencari.',
                ])
                ->withInput();
        }

        $oldPosterPath = $post->poster;
        $newPosterPath = null;

        // Upload poster baru jika pengguna memilih gambar pengganti.
        if ($request->hasFile('poster')) {
            $newPosterPath = StoredFile::storeUploaded(
                $request->file('poster'),
                'posters',
                'public'
            );

            if (! $newPosterPath) {
                return back()
                    ->withInput($request->except('poster'))
                    ->with('error', 'Poster gagal diunggah. Silakan coba lagi.');
            }
        }

        try {
            DB::transaction(function () use ($post, $validated, $newPosterPath): void {
                $previousStatus = $post->post_status;

                $post->title = $validated['title'];
                $post->category_id = $validated['category_id'];
                $post->description = $validated['description'];
                $post->needed_members = (int) $validated['needed_members'];
                $post->member_criteria = $validated['member_criteria'] ?? null;
                $post->post_status = $validated['status'];

                if ($newPosterPath) {
                    $post->poster = $newPosterPath;
                }

                if ($validated['status'] === 'completed') {
                    if ($previousStatus !== 'completed') {
                        $post->status_change_time = now();
                        $post->deletion_schedule = now()->addDays(2);
                    }
                } else {
                    $post->status_change_time = null;
                    $post->deletion_schedule = null;
                }

                $post->save();
            });
        } catch (Throwable $exception) {
            if ($newPosterPath) {
                StoredFile::deletePath($newPosterPath, ['public']);
            }

            report($exception);

            return back()
                ->withInput($request->except('poster'))
                ->with('error', 'Postingan gagal diperbarui. Silakan coba lagi.');
        }

        // Hapus poster lama setelah poster baru berhasil disimpan.
        if ($newPosterPath && $oldPosterPath) {
            StoredFile::deletePath($oldPosterPath, ['public']);
        }

        return redirect()
            ->route('posts.index')
            ->with('success', 'Postingan berhasil diperbarui.');
    }

    /**
     * Display the Create Competition Post page.
     */
    public function create(): View
    {// menampilkan halaman untuk membuat postingan kompetisi baru
        $this->authenticatedAccount();// pastikan pengguna sudah login dan memiliki akun yang valid

        $categories = Category::query()// mengambil semua kategori kompetisi dari database
            ->orderBy('category_name')
            ->get();

        return view('posts.create', [// render halaman create dengan data kategori yang diambil
            'categories' => $categories,
        ]);
    }

    /**
     * Store a new competition post.
     */
    public function store(Request $request): RedirectResponse
    {// memproses data yang dikirimkan setelah pengguna menekan tombol submit pada halaman create post
        $validated = $request->validate(// validasi input dari pengguna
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
                'needed_members' => ['required', 'integer', 'min:1', 'max:10'],
                'member_criteria' => ['nullable', 'string'],
            ],
            [// pesan kesalahan khusus untuk validasi input
                'title.required' => 'Judul kompetisi wajib diisi.',
                'title.max' => 'Judul kompetisi maksimal 255 karakter.',
                'category_id.required' => 'Silakan pilih kategori kompetisi.',
                'category_id.exists' => 'Kategori yang dipilih tidak tersedia.',
                'description.required' => 'Deskripsi kompetisi wajib diisi.',
                'poster.required' => 'Poster kompetisi wajib diunggah.',
                'poster.image' => 'File poster harus berupa gambar.',
                'poster.mimes' => 'Format poster harus JPG, JPEG, PNG, atau WEBP.',
                'poster.max' => 'Ukuran poster maksimal 2 MB.',
                'needed_members.required' => 'Jumlah anggota yang dibutuhkan wajib diisi.',
                'needed_members.integer' => 'Jumlah anggota harus berupa angka bulat.',
                'needed_members.min' => 'Minimal membutuhkan 1 anggota tim.',
                'needed_members.max' => 'Maksimal 10 anggota tim per postingan.',
            ]
        );

        // Get the currently logged-in account.
        $account = $this->authenticatedAccount();

        // Upload the competition poster (saved locally and synced to shared database storage).
        $posterPath = StoredFile::storeUploaded($request->file('poster'), 'posters', 'public');

        if (! $posterPath) {// jika unggahan poster gagal, kembalikan ke halaman sebelumnya dengan pesan kesalahan
            return back()
                ->withInput($request->except('poster'))
                ->with('error', 'Poster gagal diunggah. Silakan coba lagi.');
        }

        try {// simpan data postingan baru ke database dalam transaksi untuk memastikan konsistensi data
            $post = DB::transaction(function () use ($validated, $posterPath, $account): Post {
                return Post::create([
                    'account_id' => $account->account_id,
                    'category_id' => $validated['category_id'],
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'poster' => $posterPath,
                    'needed_members' => (int) $validated['needed_members'],
                    'member_criteria' => $validated['member_criteria'] ?? null,
                    'post_status' => 'active',
                ]);
            });
        } catch (Throwable $exception) {// jika terjadi kesalahan saat menyimpan data, hapus poster yang baru diunggah dan kembalikan ke halaman sebelumnya dengan pesan kesalahan
            StoredFile::deletePath($posterPath, ['public']);

            report($exception);

            return back()
                ->withInput($request->except('poster'))
                ->with('error', 'Postingan gagal disimpan. Silakan coba lagi.');
        }

        return redirect()// arahkan pengguna ke halaman utama setelah berhasil membuat postingan baru
            ->route('home')
            ->with('success', 'Postingan kompetisi berhasil diterbitkan!');
    }
}
