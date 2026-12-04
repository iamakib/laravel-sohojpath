# অধ্যায় ০৪: প্রথম প্রজেক্ট, ফোল্ডার স্ট্রাকচার ও Artisan

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ০৪-এর সব কোড, বইয়ের ক্রমে।

### ১. টার্মিনাল

```bash
$ cd ~\Herd
$ laravel new kotha
```

### ২. টার্মিনাল

```bash
$ cd kotha
$ code .
$ composer run dev
```

### ৩.

```text
kotha/
├── app/
│   ├── Http/Controllers/
│   ├── Models/User.php
│   └── Providers/
├── bootstrap/
│   └── app.php
├── config/
├── database/
│   ├── migrations/
│   └── database.sqlite
├── public/
│   └── index.php
├── resources/views/
├── routes/
│   ├── web.php
│   └── console.php
├── storage/
├── tests/
├── vendor/
├── .env
├── artisan
└── composer.json
```

### ৪. .env

```ini
APP_NAME=Kotha
APP_ENV=local
# APP_KEY ইনস্টলার স্বয়ংক্রিয়ভাবে তৈরি করেছে
APP_KEY=base64:x8Yz...
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
```

### ৫. টার্মিনাল

```bash
$ php artisan tinker
> config('app.name')
= "Kotha"
> now()->format('d M Y')
= "05 Dec 2026"
> exit
```

### ৬. টার্মিনাল

```bash
# সাইট বন্ধ (সবাই 503 পেজ দেখবে)
$ php artisan down
# গোপন লিংক দিয়ে শুধু আপনি ঢুকতে পারবেন: http://localhost:8000/my-secret
$ php artisan down --secret="my-secret"
# সাইট আবার চালু
$ php artisan up
```
