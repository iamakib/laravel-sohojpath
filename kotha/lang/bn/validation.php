<?php

// অধ্যায় ১৪: বাংলায় ভ্যালিডেশন বার্তা (.env-এ APP_LOCALE=bn)
// এখানে নেই এমন রুলের বার্তা ইংরেজিতে (APP_FALLBACK_LOCALE=en) দেখাবে।
// সম্পূর্ণ অনুবাদ চাইলে: https://github.com/Laravel-Lang/lang

return [
    'accepted' => ':attribute গ্রহণ করতে হবে।',
    'boolean' => ':attribute হ্যাঁ অথবা না হতে হবে।',
    'confirmed' => ':attribute নিশ্চিতকরণের সাথে মেলেনি।',
    'date' => ':attribute একটি বৈধ তারিখ নয়।',
    'email' => ':attribute একটি বৈধ ইমেইল ঠিকানা হতে হবে।',
    'exists' => 'বাছাই করা :attribute সঠিক নয়।',
    'image' => ':attribute অবশ্যই একটি ছবি হতে হবে।',
    'in' => 'বাছাই করা :attribute সঠিক নয়।',
    'integer' => ':attribute একটি পূর্ণসংখ্যা হতে হবে।',
    'max' => [
        'array' => ':attribute-এ :max-টির বেশি আইটেম থাকতে পারবে না।',
        'file' => ':attribute :max কিলোবাইটের বেশি হতে পারবে না।',
        'numeric' => ':attribute :max-এর বেশি হতে পারবে না।',
        'string' => ':attribute :max অক্ষরের বেশি হতে পারবে না।',
    ],
    'mimes' => ':attribute অবশ্যই এই ধরনের ফাইল হতে হবে: :values।',
    'min' => [
        'array' => ':attribute-এ অন্তত :min-টি আইটেম থাকতে হবে।',
        'file' => ':attribute অন্তত :min কিলোবাইট হতে হবে।',
        'numeric' => ':attribute অন্তত :min হতে হবে।',
        'string' => ':attribute অন্তত :min অক্ষরের হতে হবে।',
    ],
    'numeric' => ':attribute একটি সংখ্যা হতে হবে।',
    'required' => ':attribute ফিল্ডটি আবশ্যক।',
    'string' => ':attribute লেখা (string) হতে হবে।',
    'unique' => 'এই :attribute আগেই ব্যবহৃত হয়েছে।',
    'uploaded' => ':attribute আপলোড করা যায়নি।',
    'url' => ':attribute একটি বৈধ URL হতে হবে।',

    'attributes' => [
        'title' => 'শিরোনাম',
        'body' => 'লেখা',
        'category_id' => 'ক্যাটাগরি',
        'cover' => 'কভার ছবি',
        'name' => 'নাম',
        'email' => 'ইমেইল',
        'password' => 'পাসওয়ার্ড',
        'device_name' => 'ডিভাইসের নাম',
    ],
];
