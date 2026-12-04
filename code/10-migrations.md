# অধ্যায় ১০: ডেটাবেস, মাইগ্রেশন ও সিডার

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ১০-এর সব কোড, বইয়ের ক্রমে।

### ১. .env

```ini
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```

### ২. .env

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kotha
DB_USERNAME=root
DB_PASSWORD=
```

### ৩. টার্মিনাল

```bash
$ php artisan make:migration create_categories_table
   INFO  Migration [database/migrations/2026_12_05_101500_create_categories_table.php] created successfully.
```

### ৪. database/migrations/2026_12_05_101500_create_categories_table.php

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
```

### ৫. টার্মিনাল

```bash
$ php artisan migrate
   INFO  Running migrations.
  2026_12_05_101500_create_categories_table ............ 12.40ms DONE
```

### ৬.

```php
$table->string('subtitle')->nullable();        // খালি (NULL) থাকতে পারবে
$table->integer('views')->default(0);          // ডিফল্ট মান
$table->string('email')->unique();             // একই মান দুবার নয়
$table->string('title', 150);                  // সর্বোচ্চ দৈর্ঘ্য 150
$table->timestamp('published_at')->nullable()->index(); // দ্রুত খোঁজার জন্য
```

### ৭. টার্মিনাল

```bash
$ php artisan make:migration create_posts_table
```

### ৮. database/migrations/..._create_posts_table.php

```php
public function up(): void
{
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('category_id')->nullable()
              ->constrained()->nullOnDelete();
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('body');
        $table->timestamp('published_at')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('posts');
}
```

### ৯. টার্মিনাল

```bash
$ php artisan migrate
$ php artisan migrate:status     # কোনগুলো চলেছে তার তালিকা
```

### ১০. টার্মিনাল

```bash
$ php artisan make:migration add_views_to_posts_table
```

### ১১.

```php
public function up(): void
{
    Schema::table('posts', function (Blueprint $table) {   // create নয়, table
        $table->unsignedInteger('views')->default(0)->after('body');
    });
}

public function down(): void
{
    Schema::table('posts', function (Blueprint $table) {
        $table->dropColumn('views');
    });
}
```

### ১২. টার্মিনাল

```bash
$ php artisan make:seeder CategorySeeder
```

### ১৩. database/seeders/CategorySeeder.php

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name' => 'প্রযুক্তি', 'slug' => 'technology'],
            ['name' => 'ভ্রমণ',    'slug' => 'travel'],
            ['name' => 'সাহিত্য',   'slug' => 'literature'],
        ]);
    }
}
```

### ১৪. database/seeders/DatabaseSeeder.php

```php
public function run(): void
{
    // ... আগে থেকে থাকা Test User তৈরির কোড
    $this->call(CategorySeeder::class);
}
```

### ১৫. টার্মিনাল

```bash
$ php artisan db:seed
   INFO  Seeding database.
  Database\Seeders\CategorySeeder ..................... 3 ms DONE
```
