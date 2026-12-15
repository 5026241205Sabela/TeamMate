<?php

use App\Http\Controllers\Admin\AccountVerificationController;
use App\Http\Controllers\Admin\ReportModerationController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CompetitionPostController;
use App\Http\Controllers\JoinRequestController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        $account = Auth::user();

        if ($account->isAdmin()) {
            return to_route('admin.verifications.index');
        }

        if ($account->isRejectedByAdmin() && request()->query('tab') === 'register') {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return view('landing');
        }

        if (! $account->isApprovedByAdmin() || ! $account->hasVerifiedEmail()) {
            return to_route('verification.notice');
        }

        return to_route('home');
    }

    return view('landing');
})->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/forgot-password', [LoginController::class, 'forgotPassword'])->name('password.request');
});

Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->whereNumber('id')
    ->middleware('throttle:6,1')
    ->name('verification.verify');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/verifications');
    Route::get('/verifications', [AccountVerificationController::class, 'index'])->name('verifications.index');
    Route::patch('/verifications/{account}/approve', [AccountVerificationController::class, 'approve'])
        ->whereNumber('account')
        ->name('verifications.approve');
    Route::patch('/verifications/{account}/reject', [AccountVerificationController::class, 'reject'])
        ->whereNumber('account')
        ->name('verifications.reject');
    Route::get('/verifications/{account}/ktm', [AccountVerificationController::class, 'ktm'])
        ->whereNumber('account')
        ->name('verifications.ktm');

    Route::get('/reports', [ReportModerationController::class, 'index'])->name('reports.index');
    Route::delete('/reports/{post}/remove-post', [ReportModerationController::class, 'removePost'])
        ->whereNumber('post')
        ->name('reports.remove-post');
    Route::patch('/reports/{post}/keep-post', [ReportModerationController::class, 'keepPost'])
        ->whereNumber('post')
        ->name('reports.keep-post');
});

Route::middleware(['auth', 'account.verified'])->group(function () {

    // Filter Posts
    Route::get('/home', [PostController::class, 'home'])->name('home');
    Route::get('/posts/latest', [PostController::class, 'latest'])->name('posts.latest');

    // Competition Posts (create, show, destroy, my-posts, edit status)
    Route::get('/create-post', [CompetitionPostController::class, 'create'])
        ->name('posts.create');

    Route::post('/create-post', [CompetitionPostController::class, 'store'])
        ->name('posts.store');

    Route::get('/my-posts', [CompetitionPostController::class, 'index'])
        ->name('posts.index');

    Route::get('/my-posts/{post}/edit', [CompetitionPostController::class, 'edit'])
        ->whereNumber('post')
        ->name('posts.edit');

    Route::patch('/my-posts/{post}/status', [CompetitionPostController::class, 'updateStatus'])
        ->whereNumber('post')
        ->name('posts.update-status');

    Route::patch('/my-posts/{post}', [CompetitionPostController::class, 'update'])
        ->whereNumber('post')
        ->name('posts.update');

    Route::get('/posts/{post}', [CompetitionPostController::class, 'show'])
        ->whereNumber('post')
        ->name('posts.show');

    Route::get('/posts/{post}/poster', [CompetitionPostController::class, 'poster'])
        ->whereNumber('post')
        ->name('posts.poster');

    Route::delete('/posts/{post}', [CompetitionPostController::class, 'destroy'])
        ->whereNumber('post')
        ->name('posts.destroy');

    // Join Requests
    Route::get('/posts/{post}/apply', [JoinRequestController::class, 'create'])
        ->whereNumber('post')
        ->name('join-requests.create');

    Route::post('/posts/{post}/apply', [JoinRequestController::class, 'store'])
        ->whereNumber('post')
        ->name('join-requests.store');

    Route::get('/join-requests', [JoinRequestController::class, 'index'])
        ->name('join-requests.index');

    Route::patch('/join-requests/{joinRequest}/status', [JoinRequestController::class, 'updateStatus'])
        ->whereNumber('joinRequest')
        ->name('join-requests.update-status');

    Route::get('/join-requests/{joinRequest}/file', [JoinRequestController::class, 'downloadFile'])
        ->whereNumber('joinRequest')
        ->name('join-requests.file');

    // Reports
    Route::get('/reports/create/{post}', [ReportController::class, 'create'])
        ->whereNumber('post')
        ->name('reports.create');

    Route::post('/reports/{post}', [ReportController::class, 'store'])
        ->whereNumber('post')
        ->middleware('throttle:10,1')
        ->name('reports.store');

    // Notifications & Profile
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::patch('/profile/linkedin', [ProfileController::class, 'updateLinkedin'])
        ->name('profile.linkedin.update');

    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo.update');

    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])
        ->name('profile.photo.destroy');

    Route::get('/profiles/{account}', [ProfileController::class, 'showMember'])
        ->whereNumber('account')
        ->name('profiles.show');

    Route::get('/profiles/{account}/photo', [ProfileController::class, 'photo'])
        ->whereNumber('account')
        ->name('profiles.photo');
});
