<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // লগইন করে দেখার জন্য: test@example.com / password
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call(CategorySeeder::class);

        // অধ্যায় ১১: ৩ জন লেখক, ৩০টি পোস্ট
        $writers = User::factory(3)->create();
        $posts = Post::factory(30)->recycle($writers)->create();

        // অধ্যায় ১২: কিছু ট্যাগ ও মন্তব্য, যাতে বিস্তারিত পেজ খালি না দেখায়
        $tags = collect(['laravel', 'php', 'বাংলা', 'টিউটোরিয়াল'])
            ->map(fn ($name) => Tag::create(['name' => $name]));

        foreach ($posts as $post) {
            $post->tags()->attach($tags->random(2)->pluck('id'));
        }

        Comment::factory(40)
            ->recycle($posts)
            ->recycle($writers->push($testUser))
            ->create();
    }
}
