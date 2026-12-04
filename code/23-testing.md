# অধ্যায় ২৩: টেস্টিং ও ডিবাগিং

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ২৩-এর সব কোড, বইয়ের ক্রমে।

### ১. টার্মিনাল

```bash
$ php artisan test

   PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   PASS  Tests\Feature\ExampleTest
  ✓ the application returns a successful response            0.09s

  Tests:    2 passed (2 assertions)
  Duration: 0.21s
```

### ২. tests/Pest.php

```php
pest()->extend(Tests\TestCase::class)
    ->use(Illuminate\Foundation\Testing\RefreshDatabase::class)
    ->in('Feature');
```

### ৩. tests/TestCase.php

```php
abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();   // টেস্টে CSS/JS বিল্ড লাগবে না
    }
}
```

### ৪. টার্মিনাল

```bash
$ php artisan make:test PostTest
   INFO  Test [tests/Feature/PostTest.php] created successfully.
```

### ৫. tests/Feature/PostTest.php

```php
<?php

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
```

### ৬. টার্মিনাল

```bash
$ php artisan test --filter=PostTest

   PASS  Tests\Feature\PostTest
  ✓ post list shows published posts                           0.12s
  ✓ guests are sent to login when creating a post             0.02s
  ✓ a logged in user can publish a post                       0.03s
  ✓ title is required                                         0.02s
  ✓ only the author can delete a post                         0.02s

  Tests:    5 passed (9 assertions)
```

### ৭.

```php
use Laravel\Sanctum\Sanctum;

test('api returns paginated posts', function () {
    Post::factory(3)->create(['published_at' => now()]);

    $this->getJson('/api/posts')
        ->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure(['data', 'links', 'meta']);
});

test('api user with token can create a post', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/posts', ['title' => 'API', 'body' => str_repeat('ক', 25)])
        ->assertCreated();
});
```

### ৮.

```php
public function store(PostRequest $request)
{
    dd($request->all(), $request->validated());   // কী এলো, কী যাচাই হলো?
    // ...
}

Post::where('views', '>', 10)->latest()->dd();    // SQL ও bindings দেখায়
```
