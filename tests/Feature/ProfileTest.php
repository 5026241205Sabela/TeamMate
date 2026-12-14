<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\StoredFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('local');
    Storage::fake('public');
});

test('verified student can view another student profile with active posts while private account metadata stays hidden', function () {
    $author = makeAccount([
        'full_name' => 'Husna Sabela',
        'email' => 'husna@student.test',
        'university' => 'Institut Teknologi Sepuluh Nopember',
        'nim' => '5026249999',
        'phone_number' => '081299998888',
    ]);
    $viewer = makeAccount([
        'full_name' => 'Arthur Pratama',
        'email' => 'arthur@student.test',
        'nim' => '5026241111',
    ]);

    $category = Category::firstOrCreate(['category_name' => 'Teknologi']);

    $activePost = Post::create([
        'account_id' => $author->account_id,
        'category_id' => $category->category_id,
        'title' => 'TT BERKARJA 2027',
        'description' => 'Open recruitment tim kompetisi.',
        'post_status' => 'active',
        'date_created' => now(),
    ]);

    Post::create([
        'account_id' => $author->account_id,
        'category_id' => $category->category_id,
        'title' => 'Closed Internal Project',
        'description' => 'Sudah ditutup.',
        'post_status' => 'closed',
        'date_created' => now(),
    ]);

    $this->actingAs($viewer)
        ->get(route('posts.show', $activePost->post_id))
        ->assertOk()
        ->assertSee(route('profiles.show', $author->account_id), false);

    $this->actingAs($viewer)
        ->get(route('profiles.show', $author->account_id))
        ->assertOk()
        ->assertSee('Husna Sabela')
        ->assertSee('Institut Teknologi Sepuluh Nopember')
        ->assertSee('husna@student.test')
        ->assertSee('081299998888')
        ->assertSee('TT BERKARJA 2027')
        ->assertDontSee('Closed Internal Project')
        ->assertDontSee('5026249999')
        ->assertDontSee('Simpan Foto');
});

test('students cannot view pending, rejected, or admin profiles or stream their profile photos', function () {
    $viewer = makeAccount(['email' => 'viewer@student.test', 'nim' => '5026242001']);
    $pendingPhoto = UploadedFile::fake()->image('pending.jpg', 200, 200)->store('avatars', 'public');
    $adminPhoto = UploadedFile::fake()->image('admin.jpg', 200, 200)->store('avatars', 'public');
    $pending = makeAccount([
        'email' => 'pending@student.test',
        'nim' => '5026242002',
        'verification_status' => 'pending',
        'profile_photo' => $pendingPhoto,
    ], verified: false);
    $admin = makeAccount([
        'email' => 'admin@teammate.test',
        'nim' => '0000000001',
        'role' => 'admin',
        'profile_photo' => $adminPhoto,
    ]);

    $this->actingAs($viewer)
        ->get(route('profiles.show', $pending->account_id))
        ->assertNotFound();

    $this->actingAs($viewer)
        ->get(route('profiles.photo', $pending->account_id))
        ->assertNotFound();

    $this->actingAs($viewer)
        ->get(route('profiles.show', $admin->account_id))
        ->assertNotFound();

    $this->actingAs($viewer)
        ->get(route('profiles.photo', $admin->account_id))
        ->assertNotFound();
});

test('student can upload, stream, replace, and delete their profile photo', function () {
    $student = makeAccount(['email' => 'foto@student.test', 'nim' => '5026243001']);

    $this->actingAs($student)
        ->post(route('profile.photo.update'), [
            'profile_photo' => UploadedFile::fake()->image('avatar-1.jpg', 300, 300),
        ])
        ->assertRedirect(route('profile.show'))
        ->assertSessionHas('success');

    $student->refresh();
    $firstPath = $student->profile_photo;

    expect($firstPath)->not->toBeNull();
    Storage::disk('public')->assertExists($firstPath);

    $this->actingAs($student)
        ->get(route('profiles.photo', $student->account_id))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg')
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    $this->actingAs($student)
        ->get(route('profile.show'))
        ->assertOk()
        ->assertSee(route('profiles.photo', $student->account_id), false);

    // Replace photo and verify old file is cleaned up.
    $this->actingAs($student)
        ->post(route('profile.photo.update'), [
            'profile_photo' => UploadedFile::fake()->image('avatar-2.png', 300, 300),
        ])
        ->assertRedirect(route('profile.show'))
        ->assertSessionHas('success');

    $student->refresh();
    $secondPath = $student->profile_photo;

    expect($secondPath)->not->toBe($firstPath);
    Storage::disk('public')->assertMissing($firstPath);
    Storage::disk('public')->assertExists($secondPath);

    // Delete photo and verify fallback returns 404 on photo endpoint.
    $this->actingAs($student)
        ->delete(route('profile.photo.destroy'))
        ->assertRedirect(route('profile.show'))
        ->assertSessionHas('success');

    $student->refresh();
    expect($student->profile_photo)->toBeNull();
    Storage::disk('public')->assertMissing($secondPath);

    $this->actingAs($student)
        ->get(route('profiles.photo', $student->account_id))
        ->assertNotFound();
});

test('profile photo upload rejects non-image files', function () {
    $student = makeAccount(['email' => 'invalid@student.test', 'nim' => '5026243002']);

    $this->actingAs($student)
        ->from(route('profile.show'))
        ->post(route('profile.photo.update'), [
            'profile_photo' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect(route('profile.show'))
        ->assertSessionHasErrors('profile_photo');
});

test('uploaded profile photo and competition poster still render from shared database storage when missing on another machine local disk', function () {
    $owner = makeAccount(['email' => 'shared@student.test', 'nim' => '5026243010']);
    $teammate = makeAccount(['email' => 'teammate@student.test', 'nim' => '5026243011']);
    $category = Category::firstOrCreate(['category_name' => 'Teknologi']);

    $this->actingAs($owner)
        ->post(route('profile.photo.update'), [
            'profile_photo' => UploadedFile::fake()->image('shared-avatar.jpg', 200, 200),
        ])
        ->assertRedirect(route('profile.show'));

    $this->actingAs($owner)
        ->post(route('posts.store'), [
            'title' => 'Shared Cloud Poster Post',
            'category_id' => $category->category_id,
            'description' => 'Poster ini harus tampil di laptop teman.',
            'needed_members' => 3,
            'poster' => UploadedFile::fake()->image('shared-poster.jpg', 400, 500),
        ])
        ->assertRedirect();

    $owner->refresh();
    $post = Post::firstWhere('title', 'Shared Cloud Poster Post');
    expect($post)->not->toBeNull();

    // Simulate a teammate's laptop where local storage does not have the uploaded files.
    Storage::disk('public')->delete($owner->profile_photo);
    Storage::disk('public')->delete($post->poster);
    StoredFile::flushCache();

    Storage::disk('public')->assertMissing($owner->profile_photo);
    Storage::disk('public')->assertMissing($post->poster);

    $this->actingAs($teammate)
        ->get(route('posts.show', $post->post_id))
        ->assertOk()
        ->assertSee(route('posts.poster', $post->post_id), false)
        ->assertSee(route('profiles.photo', $owner->account_id), false);

    $this->actingAs($teammate)
        ->get(route('posts.poster', $post->post_id))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg');

    $this->actingAs($teammate)
        ->get(route('profiles.photo', $owner->account_id))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg');
});

test('student can save, display, and clear a valid LinkedIn profile url while invalid urls are rejected', function () {
    $student = makeAccount(['email' => 'linkedin@student.test', 'nim' => '5026243020']);

    $this->actingAs($student)
        ->from(route('profile.show'))
        ->patch(route('profile.linkedin.update'), [
            'linkedin_url' => 'https://example.com/not-linkedin',
        ])
        ->assertRedirect(route('profile.show'))
        ->assertSessionHasErrors('linkedin_url');

    $this->actingAs($student)
        ->patch(route('profile.linkedin.update'), [
            'linkedin_url' => 'https://www.linkedin.com/in/arthur-morgan/',
        ])
        ->assertRedirect(route('profile.show'))
        ->assertSessionHas('success');

    expect($student->fresh()->linkedin_url)->toBe('https://www.linkedin.com/in/arthur-morgan/');

    $this->actingAs($student)
        ->patch(route('profile.linkedin.update'), [
            'linkedin_url' => null,
        ])
        ->assertRedirect(route('profile.show'))
        ->assertSessionHas('success');

    expect($student->fresh()->linkedin_url)->toBeNull();
});
