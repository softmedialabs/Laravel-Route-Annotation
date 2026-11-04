# Laravel Routing Comparison Cheatsheet

Quick reference mapping traditional Laravel route definitions (`routes/web.php` / `routes/api.php`) to `softmedialabs/laravel-route-annotation` attributes.

| Traditional Laravel Routing | Route Annotation Attribute |
|---|---|
| `Route::get('/users', [UserController::class, 'index']);` | `#[Get('/users')]` |
| `Route::post('/users', [UserController::class, 'store']);` | `#[Post('/users')]` |
| `Route::put('/users/{id}', [UserController::class, 'update']);` | `#[Put('/users/{id}')]` |
| `Route::patch('/users/{id}', [UserController::class, 'patch']);` | `#[Patch('/users/{id}')]` |
| `Route::delete('/users/{id}', [UserController::class, 'destroy']);` | `#[Delete('/users/{id}')]` |
| `Route::any('/webhook', [WebhookController::class, 'handle']);` | `#[Any('/webhook')]` |
| `Route::match(['GET', 'POST'], '/contact', ...);` | `#[Route(methods: ['GET', 'POST'], uri: '/contact')]` |
| `Route::fallback([ErrorController::class, 'missing']);` | `#[Fallback]` on method |
| `->name('users.index')` | `name: 'users.index'` parameter or `#[RouteName('users.index')]` |
| `->middleware(['auth', 'verified'])` | `#[Middleware(['auth', 'verified'])]` |
| `->withoutMiddleware(['auth'])` | `#[WithoutMiddleware('auth')]` |
| `->can('update', 'post')` | `#[Can('update', 'post')]` |
| `->whereNumber('id')` | `#[WhereNumber('id')]` |
| `->whereAlpha('name')` | `#[WhereAlpha('name')]` |
| `->whereAlphaNumeric('code')` | `#[WhereAlphaNumeric('code')]` |
| `->whereUuid('id')` | `#[WhereUuid('id')]` |
| `->whereUlid('id')` | `#[WhereUlid('id')]` |
| `->whereIn('role', ['admin', 'user'])` | `#[WhereIn('role', ['admin', 'user'])]` |
| `->where('slug', '[a-z0-9-]+')` | `#[Where('slug', '[a-z0-9-]+')]` |
| `->domain('api.myapp.com')` | `#[Domain('api.myapp.com')]` |
| `->defaults('page', 1)` | `#[Defaults(['page' => 1])]` |
| `->withTrashed()` | `#[WithTrashed]` |
| `->scopeBindings()` | `#[ScopeBindings]` |
| `->withoutScopedBindings()` | `#[WithoutScopedBindings]` |
| `Route::resource('photos', PhotoController::class);` | `#[Resource('photos')]` on controller class |
| `Route::apiResource('posts', PostController::class);` | `#[ApiResource('posts')]` on controller class |

---

## Grouping Comparison

### Traditional Route Group:
```php
// routes/api.php
Route::prefix('api/v1/users')
    ->name('api.v1.users.')
    ->middleware(['api', 'auth:sanctum'])
    ->whereNumber('id')
    ->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/{id}', [UserController::class, 'show'])->name('show');
    });
```

### Route Annotation Equivalent:
```php
// app/Http/Controllers/Api/V1/UserController.php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use SoftmediaLabs\RouteAnnotation\Attributes\Get;
use SoftmediaLabs\RouteAnnotation\Attributes\Middleware;
use SoftmediaLabs\RouteAnnotation\Attributes\Prefix;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereNumber;

#[Prefix('api/v1/users', name: 'api.v1.users.')]
#[Middleware(['api', 'auth:sanctum'])]
#[WhereNumber('id')]
class UserController extends Controller
{
    #[Get('/', name: 'index')]
    public function index() { ... }

    #[Get('/{id}', name: 'show')]
    public function show(int $id) { ... }
}
```
No route file editing needed!
