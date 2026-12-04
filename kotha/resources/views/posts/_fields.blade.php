<label class="block font-semibold mb-1">শিরোনাম</label>
<input type="text" name="title" value="{{ old('title', $post->title) }}"
       class="w-full border rounded p-2 @error('title') border-red-500 @enderror">
@error('title')
    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
@enderror

<label class="block font-semibold mb-1 mt-4">ক্যাটাগরি</label>
<select name="category_id" class="w-full border rounded p-2">
    <option value="">— বাছাই করুন —</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}"
            @selected(old('category_id', $post->category_id) == $category->id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>

<label class="block font-semibold mb-1 mt-4">লেখা</label>
<textarea name="body" rows="8"
    class="w-full border rounded p-2">{{ old('body', $post->body) }}</textarea>
@error('body')
    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
@enderror

<label class="block font-semibold mb-1 mt-4">কভার ছবি (ঐচ্ছিক)</label>
<input type="file" name="cover" accept="image/*" class="mb-2">
@error('cover')
    <p class="text-red-600 text-sm">{{ $message }}</p>
@enderror
