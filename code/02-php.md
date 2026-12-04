# অধ্যায় ০২: Laravel-এর জন্য জরুরি PHP ও Composer

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ০২-এর সব কোড, বইয়ের ক্রমে।

### ১. test.php

```php
<?php

$name = 'রহিম';                 // স্ট্রিং
$age = 25;                       // ইন্টিজার
$skills = ['PHP', 'Laravel'];    // সাধারণ অ্যারে

$user = [                        // অ্যাসোসিয়েটিভ অ্যারে
    'name'  => 'রহিম',
    'email' => 'rahim@example.com',
];

echo "নাম: {$user['name']}, বয়স: $age\n";
echo $user['phone'] ?? 'ফোন নম্বর নেই';   // ?? = মান না থাকলে বিকল্প

function greet(string $name, string $greeting = 'হ্যালো'): string
{
    return "$greeting, $name!";
}

echo greet('করিম');                    // হ্যালো, করিম!
echo greet(greeting: 'স্বাগতম', name: 'সুমি');  // নামযুক্ত আর্গুমেন্ট
```

### ২. test.php

```php
<?php

class Post
{
    // কনস্ট্রাক্টর প্রপার্টি প্রমোশন: প্যারামিটার থেকেই প্রপার্টি তৈরি
    public function __construct(
        public string $title,
        private int $views = 0,
    ) {}

    public function addView(): void
    {
        $this->views++;          // $this = বর্তমান অবজেক্ট
    }

    public function views(): int
    {
        return $this->views;
    }

    public static function make(string $title): static
    {
        return new static($title);
    }
}

$post = new Post('Laravel শেখা শুরু');   // অবজেক্ট তৈরি
$post->addView();                        // -> দিয়ে মেথড কল
echo $post->title . ' — ' . $post->views() . ' বার দেখা হয়েছে';

$another = Post::make('দ্বিতীয় পোস্ট');   // :: দিয়ে স্ট্যাটিক মেথড কল
```

### ৩. টার্মিনাল

```bash
$ php test.php
Laravel শেখা শুরু — 1 বার দেখা হয়েছে
```

### ৪. app/Models/Post.php

```php
<?php

namespace App\Models;            // এই ক্লাসের "ঠিকানা"

use Illuminate\Database\Eloquent\Model;   // অন্য নেমস্পেসের ক্লাস আনা

class Post extends Model
{
    //
}
```

### ৫. test.php

```php
<?php

$prices = [100, 250, 400];

// সাধারণ ক্লোজার
$withVat = array_map(function ($price) {
    return $price * 1.15;
}, $prices);

// একই কাজ অ্যারো ফাংশনে
$withVat = array_map(fn ($price) => $price * 1.15, $prices);

// Laravel-এ এমন কোড দেখবেন:
// Route::get('/', function () { return view('welcome'); });
```

### ৬.

```php
#[Fillable(['name', 'email', 'password'])]
class User extends Authenticatable
```

### ৭. টার্মিনাল

```bash
# composer.json অনুযায়ী সব প্যাকেজ ইনস্টল
$ composer install
# নতুন প্যাকেজ যোগ করা
$ composer require laravel/sanctum
# প্যাকেজ আপডেট করা
$ composer update
```

### ৮.

```php
use Illuminate\Http\Request;

Route::post('/posts', function (Request $request) {
    // $request অবজেক্টটি Laravel নিজেই তৈরি করে দিয়েছে!
    return $request->input('title');
});
```
