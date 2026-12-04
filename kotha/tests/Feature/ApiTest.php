<?php

// অধ্যায় ২০–২১: REST API ও Sanctum টোকেন

use App\Models\Post;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

test('the API lists published posts as JSON', function () {
    Post::factory()->create(['published_at' => now()]);

    $this->getJson('/api/posts')
        ->assertOk()
        ->assertJsonStructure(['data' => [['id', 'title', 'slug', 'body', 'cover_url', 'author', 'category', 'published_at']], 'links', 'meta']);
});

test('a missing post returns a JSON 404', function () {
    $this->getJson('/api/posts/9999')->assertNotFound()->assertJsonStructure(['message']);
});

test('login returns a token', function () {
    $user = User::factory()->create();

    $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password',
        'device_name' => 'pest',
    ])->assertOk()->assertJsonStructure(['user' => ['id', 'name', 'email'], 'token']);
});

test('login fails with a wrong password', function () {
    $user = User::factory()->create();

    $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'wrong',
        'device_name' => 'pest',
    ])->assertUnprocessable()->assertJsonValidationErrors('email');
});

test('creating a post without a token is 401', function () {
    $this->postJson('/api/posts', ['title' => 'x', 'body' => str_repeat('ক', 30)])
        ->assertUnauthorized();
});

test('a token user can create a post', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/posts', [
        'title' => 'API থেকে প্রথম পোস্ট',
        'body' => 'মোবাইল অ্যাপ থেকে লেখা হলো, কী মজা! আরও কিছু লিখি।',
    ])->assertCreated()->assertJsonPath('data.title', 'API থেকে প্রথম পোস্ট');
});

test('a token user cannot delete someone else\'s post', function () {
    $post = Post::factory()->create();
    Sanctum::actingAs(User::factory()->create());

    $this->deleteJson("/api/posts/{$post->id}")->assertForbidden();
});

test('a token user can delete their own post', function () {
    $post = Post::factory()->create();
    Sanctum::actingAs($post->user);

    $this->deleteJson("/api/posts/{$post->id}")->assertNoContent();
    $this->assertModelMissing($post);
});
