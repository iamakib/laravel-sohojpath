<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case — অধ্যায় ২৩
|--------------------------------------------------------------------------
|
| Feature টেস্টগুলো Laravel-এর TestCase ব্যবহার করে, আর প্রতিটি টেস্টের আগে
| ডেটাবেস নতুন করে মাইগ্রেট হয় (RefreshDatabase)। phpunit.xml অনুযায়ী টেস্টে
| মেমোরির SQLite ডেটাবেস ব্যবহৃত হয় — আপনার আসল ডেটা নিরাপদ।
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');
