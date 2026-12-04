<?php

// অধ্যায় ২৩-এর টেস্ট

use App\Models\Post;
use App\Models\User;

test('post list shows published posts', function () {
    $post = Post::factory()->create(['published_at' => now()]);

    $this->get('/posts')
        ->assertOk()
        ->assertSee($post->title);
});

test('guests are sent to login when creating a post', function () {
    $this->get('/posts/create')->assertRedirect('/login');
});

test('a logged in user can publish a post', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/posts', [
            'title' => 'টেস্ট থেকে পোস্ট',
            'body' => 'এই লেখাটি অন্তত বিশ অক্ষরের হতে হবে, তাই একটু বড় করলাম।',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->assertDatabaseHas('posts', [
        'title' => 'টেস্ট থেকে পোস্ট',
        'user_id' => $user->id,
    ]);
});

test('title is required', function () {
    $this->actingAs(User::factory()->create())
        ->post('/posts', ['title' => '', 'body' => str_repeat('ক', 30)])
        ->assertSessionHasErrors('title');
});

test('only the author can delete a post', function () {
    $post = Post::factory()->create();          // অন্য কারো পোস্ট

    $this->actingAs(User::factory()->create())
        ->delete(route('posts.destroy', $post))
        ->assertForbidden();

    $this->assertModelExists($post);
});
