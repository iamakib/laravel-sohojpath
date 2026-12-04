<?php

// বইয়ের বাইরে কিছু বাড়তি টেস্ট — পুরো প্রজেক্ট ঠিকঠাক চলছে কি না যাচাই করতে

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('public pages open', function (string $url) {
    $this->get($url)->assertOk();
})->with(['/', '/about', '/posts', '/login', '/register']);

test('an unknown page shows the Bengali 404 page', function () {
    $this->get('/no-such-page')->assertNotFound()->assertSee('পাওয়া যায়নি');
});

test('web route names point to web URLs, not the API', function () {
    $post = Post::factory()->create();

    expect(route('posts.index', absolute: false))->toBe('/posts')
        ->and(route('posts.show', $post, absolute: false))->toBe("/posts/{$post->id}")
        ->and(route('api.posts.index', absolute: false))->toBe('/api/posts');
});

test('a visitor can register and is logged in', function () {
    $this->post('/register', [
        'name' => 'নতুন লেখক',
        'email' => 'new@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect(route('posts.index'));

    $this->assertAuthenticated();
});

test('a user can log in and log out', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('posts.index'));
    $this->assertAuthenticatedAs($user);

    $this->post('/logout')->assertRedirect(route('home'));
    $this->assertGuest();
});

test('a wrong password shows an error', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
        ->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('the author can edit their own post', function () {
    $post = Post::factory()->create();

    $this->actingAs($post->user)
        ->put(route('posts.update', $post), [
            'title' => 'নতুন শিরোনাম',
            'body' => 'হালনাগাদ করা লেখা, যথেষ্ট লম্বা যাতে ভ্যালিডেশন পার হয়।',
        ])
        ->assertRedirect(route('posts.show', $post));

    expect($post->fresh()->title)->toBe('নতুন শিরোনাম');
});

test('another user cannot open the edit page', function () {
    $post = Post::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('posts.edit', $post))
        ->assertForbidden();
});

test('a cover image is stored on the public disk', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create())->post('/posts', [
        'title' => 'ছবিসহ পোস্ট',
        'body' => 'এই পোস্টের সাথে একটি কভার ছবি আছে, দেখা যাক জমা হয় কি না।',
        'cover' => UploadedFile::fake()->image('cover.jpg'),
    ])->assertRedirect();

    Storage::disk('public')->assertExists(Post::first()->cover);
});

test('viewing a post counts once per session', function () {
    $post = Post::factory()->create();

    $this->get(route('posts.show', $post));
    $this->get(route('posts.show', $post));

    expect($post->fresh()->views)->toBe(1);
});

test('a logged in user can comment', function () {
    $post = Post::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('comments.store', $post), ['body' => 'চমৎকার লেখা!'])
        ->assertSessionHas('success');

    $this->assertDatabaseHas('comments', [
        'post_id' => $post->id,
        'user_id' => $user->id,
        'body' => 'চমৎকার লেখা!',
    ]);
});

test('guests cannot comment', function () {
    $post = Post::factory()->create();

    $this->post(route('comments.store', $post), ['body' => 'হ্যালো'])
        ->assertRedirect('/login');
});

test('the database seeder runs', function () {
    $this->seed();

    expect(Post::count())->toBe(30)
        ->and(User::where('email', 'test@example.com')->exists())->toBeTrue();
});
