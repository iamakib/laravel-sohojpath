<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PageController extends Controller
{
    public function home()
    {
        // অধ্যায় ৮-এর অনুশীলনী: হোম পেজের নিজস্ব ভিউ, সাথে সর্বশেষ ৩টি পোস্ট
        $latest = Post::whereNotNull('published_at')
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('home', ['latest' => $latest]);
    }

    public function about()
    {
        return view('about', [
            'title' => 'কথা সম্পর্কে',
            'year'  => 2026,
            'team'  => ['রহিম', 'সুমি', 'করিম'],
        ]);
    }
}
