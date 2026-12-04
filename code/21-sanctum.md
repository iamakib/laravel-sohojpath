# অধ্যায় ২১: Sanctum দিয়ে API অথেন্টিকেশন

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ২১-এর সব কোড, বইয়ের ক্রমে।

### ১. app/Models/User.php

```php
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    // ...
}
```

### ২. টার্মিনাল

```bash
$ php artisan make:controller Api/AuthController
```

### ৩. app/Http/Controllers/Api/AuthController.php

```php
public function login(Request $request)
{
    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
        'device_name' => ['required', 'string', 'max:100'],
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['ইমেইল বা পাসওয়ার্ড সঠিক নয়।'],
        ]);
    }

    return response()->json([
        'user' => $user->only('id', 'name', 'email'),
        'token' => $user->createToken($request->device_name)
                        ->plainTextToken,
    ]);
}

public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();   // শুধু এই টোকেন

    return response()->noContent();                     // 204
}
```

### ৪. routes/api.php

```php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::apiResource('posts', PostController::class)->only(['index', 'show'])
    ->names('api.posts');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('posts', PostController::class)
        ->only(['store', 'update', 'destroy'])->names('api.posts');
});
```

### ৫. app/Http/Controllers/Api/PostController.php

```php
public function store(PostRequest $request)
{
    $post = $request->user()->posts()->create([
        ...$request->validated(),
        'slug' => Str::slug($request->title) . '-' . time(),
        'published_at' => now(),
    ]);

    return (new PostResource($post))->response()->setStatusCode(201);
}

public function update(PostRequest $request, Post $post)
{
    Gate::authorize('update', $post);
    $post->update($request->validated());

    return new PostResource($post);
}

public function destroy(Post $post)
{
    Gate::authorize('delete', $post);
    $post->delete();

    return response()->noContent();
}
```

### ৬. api.http

```http
### ১. লগইন — রেসপন্স থেকে token কপি করুন
POST http://kotha.test/api/login
Accept: application/json
Content-Type: application/json

{ "email": "test@example.com", "password": "password", "device_name": "vscode" }

### ২. নতুন পোস্ট (টোকেনসহ)
@token = 3|kL9xR2...Qp
POST http://kotha.test/api/posts
Accept: application/json
Authorization: Bearer {{token}}
Content-Type: application/json

{ "title": "API থেকে প্রথম পোস্ট", "body": "মোবাইল অ্যাপ থেকে লেখা হলো, কী মজা!" }
```

### ৭.

```php
$token = $user->createToken('reader-app', ['posts:read'])->plainTextToken;

if (! $request->user()->tokenCan('posts:write')) {
    abort(403, 'এই টোকেন দিয়ে লেখা যাবে না।');
}

$user->tokens()->delete();   // সব ডিভাইস থেকে লগআউট
```
