<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // কে এডিট করতে পারবে তা PostPolicy দেখে (অধ্যায় ১৭)
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'min:20'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],  // সর্বোচ্চ 2 MB
        ];
    }

    public function messages(): array
    {
        return [
            'body.min' => 'লেখাটি অন্তত :min অক্ষরের হতে হবে — আরেকটু লিখুন!',
        ];
    }
}
