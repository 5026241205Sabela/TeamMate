<?php
// import class dan dependencies
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\StoredFile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class PostController extends Controller
{
    //method untuk menampilkan halaman utama aplikasi yang berisi feed rekrutmen dan filter
    public function home(Request $request): View|RedirectResponse
    {
        $account = $request->user(); // mengambil data akun pengguna yang sedang login

        if ($account?->isAdmin()) {
            return to_route('admin.verifications.index'); // jika akun adalah admin, arahkan ke halaman verifikasi admin
        }

        if ($account && ! $account->isApprovedByAdmin()) {
            return to_route('verification.notice'); // jika akun belum disetujui oleh admin, arahkan ke halaman pemberitahuan verifikasi
        }

        $categories = Category::query()
            ->orderBy('category_name')
            ->get();

        $posts = $this->queryActivePosts();

        return view('home', [ // render halaman utama dengan data kategori dan postingan
            'categories' => $categories,
            'posts' => $posts,
        ]);
    }

    /**
     * Render the active open team posts as an HTML fragment for the homepage feed.
     */
    public function latest(Request $request): View
    {//menampilkan postingan berdasarkan filter
        $keyword = trim($request->string('q')->toString());
        $categoryId = $request->integer('category_id');

        $posts = $this->queryActivePosts($keyword, $categoryId);

        return view('posts.partials.latest', ['posts' => $posts]);
    }

    /**
     * Fetch active recruitment posts with optional filters and pagination.
     */
    private function queryActivePosts(string $keyword = '', int $categoryId = 0): LengthAwarePaginator
    {
        $posts = Post::query()
            ->with([
                'account:account_id,full_name,university,profile_photo',
                'category:category_id,category_name',
                'acceptedJoinRequests.account:account_id,full_name,profile_photo',
            ])
            ->where('post_status', 'active')
            ->when($categoryId > 0, fn (Builder $query) => $query->where('category_id', $categoryId))
            ->when($keyword !== '', function (Builder $query) use ($keyword): void {
                $like = '%'.mb_strtolower($keyword).'%';
                $query->where(function (Builder $nested) use ($like): void {
                    $nested->whereRaw('LOWER(title) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(description, \'\')) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(member_criteria, \'\')) LIKE ?', [$like]);
                });
            })
            ->latest('date_created')
            ->orderByDesc('post_id')
            ->paginate(9)
            ->withQueryString();

        StoredFile::preloadPaths([
            auth()->user()?->profile_photo,
            ...$posts->getCollection()->pluck('poster')->all(),
            ...$posts->getCollection()->pluck('account.profile_photo')->all(),
            ...$posts->getCollection()->flatMap(fn (Post $post) => $post->acceptedJoinRequests->pluck('account.profile_photo'))->all(),
        ]);

        return $posts;
    }
}
