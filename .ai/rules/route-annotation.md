# Laravel Route Annotation Guidelines for AI Agents

## Overview
This application uses the `softmedialabs/laravel-route-annotation` package.
**CRITICAL**: Do NOT define routes in `routes/web.php` or `routes/api.php` for controllers that use Route Annotations. Instead, declare all routing definitions directly on the Controller classes and methods using PHP 8 Attributes.

## Namespace Import
Always import attributes from `SoftmediaLabs\RouteAnnotation\Attributes\*`:
```php
use SoftmediaLabs\RouteAnnotation\Attributes\Get;
use SoftmediaLabs\RouteAnnotation\Attributes\Post;
use SoftmediaLabs\RouteAnnotation\Attributes\Put;
use SoftmediaLabs\RouteAnnotation\Attributes\Patch;
use SoftmediaLabs\RouteAnnotation\Attributes\Delete;
use SoftmediaLabs\RouteAnnotation\Attributes\Options;
use SoftmediaLabs\RouteAnnotation\Attributes\Any;
use SoftmediaLabs\RouteAnnotation\Attributes\Route;
use SoftmediaLabs\RouteAnnotation\Attributes\Fallback;
use SoftmediaLabs\RouteAnnotation\Attributes\Prefix;
use SoftmediaLabs\RouteAnnotation\Attributes\RouteName;
use SoftmediaLabs\RouteAnnotation\Attributes\Domain;
use SoftmediaLabs\RouteAnnotation\Attributes\Middleware;
use SoftmediaLabs\RouteAnnotation\Attributes\WithoutMiddleware;
use SoftmediaLabs\RouteAnnotation\Attributes\Can;
use SoftmediaLabs\RouteAnnotation\Attributes\Where;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereNumber;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereAlpha;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereAlphaNumeric;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereUuid;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereUlid;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereIn;
use SoftmediaLabs\RouteAnnotation\Attributes\WithTrashed;
use SoftmediaLabs\RouteAnnotation\Attributes\ScopeBindings;
use SoftmediaLabs\RouteAnnotation\Attributes\WithoutScopedBindings;
use SoftmediaLabs\RouteAnnotation\Attributes\Defaults;
use SoftmediaLabs\RouteAnnotation\Attributes\Resource;
use SoftmediaLabs\RouteAnnotation\Attributes\ApiResource;
```

---

## Standard Controller Conventions

### 1. Grouping via Class Attributes
When all methods in a controller share a common prefix, route name prefix, domain, or middleware, put them on the Controller class:

```php
#[Prefix('api/v1/users', name: 'api.v1.users.')]
#[Middleware(['api', 'auth:sanctum'])]
#[WhereNumber('id')]
class UserController extends Controller
{
    // Routes inherit prefix 'api/v1/users' and name 'api.v1.users.*'
}
```

### 2. Method-Level Route Definition
Always provide a concise URI and named route:
```php
#[Get('/', name: 'index')]
public function index(): JsonResponse { ... }

#[Post('/', name: 'store')]
public function store(UserRequest $request): JsonResponse { ... }

#[Get('/{id}', name: 'show')]
#[WithTrashed] // Allow resolving soft-deleted model bindings
public function show(User $user): JsonResponse { ... }

#[Put('/{id}', name: 'update')]
public function update(UserRequest $request, User $user): JsonResponse { ... }

#[Delete('/{id}', name: 'destroy')]
#[Can('delete', 'user')] // Policy authorization via can:delete,user middleware
public function destroy(User $user): JsonResponse { ... }
```

### 3. Parameter Regex Constraints
Prefer explicit where helper attributes over manual regexes:
- `#[WhereNumber('id')]` or `#[WhereNumber('user_id', 'post_id')]`
- `#[WhereAlpha('name')]`
- `#[WhereAlphaNumeric('code')]`
- `#[WhereUuid('uuid')]`
- `#[WhereUlid('ulid')]`
- `#[WhereIn('status', ['active', 'inactive'])]`
- `#[Where('param', 'regex-pattern')]` for custom patterns

### 4. Middleware & Overrides
- Add middleware: `#[Middleware(['verified', 'throttle:60,1'])]`
- Exclude class middleware for specific methods: `#[WithoutMiddleware('auth:sanctum')]`
- Policy authorization: `#[Can('view', 'post')]` (maps to `can:view,post`)

### 5. Multi-method & Repeatable Attributes
When an action responds to multiple HTTP verbs:
```php
#[Get('/checkout/step-1')]
#[Post('/checkout/step-1')]
public function stepOne(Request $request) { ... }
```
Or use the generic `Route` attribute:
```php
#[Route(methods: ['GET', 'POST'], uri: '/webhook')]
public function handleWebhook() { ... }
```

### 6. Resource Controllers
For standard REST controllers, apply `#[Resource]` or `#[ApiResource]` at the class level:
```php
#[Resource('photos', only: ['index', 'show'])]
class PhotoController extends Controller
{
    public function index() { ... }
    public function show(Photo $photo) { ... }

    // Additional custom routes work seamlessly alongside resource routes:
    #[Get('/photos/featured', name: 'photos.featured')]
    public function featured() { ... }
}
```

---

## Verifying Routes
After creating or modifying annotated controllers, verify with:
- `php artisan route-annotation:list` - inspect all annotated routes
- `php artisan route:list` - verify in Laravel's full route collection
- `vendor/bin/phpunit` or `php artisan test` - run test suite
