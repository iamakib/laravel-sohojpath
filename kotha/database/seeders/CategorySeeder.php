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
