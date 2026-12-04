# লারাভেল সহজপাঠ — পাঠকদের জন্য উপকরণ

বই **"লারাভেল সহজপাঠ"** (Laravel 13.x, লেখক: মোঃ আকিবুজ্জামান)-এর সাথে ব্যবহারের জন্য।

| কী | কোথায় |
|---|---|
| বইয়ের PDF | [`pdf/`](pdf) |
| "কথা" প্রজেক্টের সম্পূর্ণ কোড | [`kotha/`](kotha) |
| প্রতিটি অধ্যায়ের কোড | [`code/`](code) |
| চিটশিট | [`cheatsheet.md`](cheatsheet.md) |
| সব অনুশীলনী | [`practice.md`](practice.md) |

## "কথা" চালানো

```bash
git clone https://github.com/iamakib/laravel-sohojpath.git
cd laravel-sohojpath/kotha
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed          # SQLite ফাইল তৈরি করতে চাইলে "yes"
php artisan storage:link
npm install
composer run dev                    # http://localhost:8000
```

নমুনা ব্যবহারকারী: `test@example.com` / `password`। টেস্ট: `php artisan test`।

ভুল পেলে বা প্রশ্ন থাকলে [Issue](https://github.com/iamakib/laravel-sohojpath/issues) খুলুন।
