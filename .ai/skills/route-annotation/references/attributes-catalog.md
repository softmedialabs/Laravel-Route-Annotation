# Route Annotation Attributes Catalog

All attributes reside in the `SoftmediaLabs\RouteAnnotation\Attributes` namespace.

---

## 1. HTTP Verbs & Routing Attributes

### `#[Route]`
Base attribute for declaring routes.
- **Targets**: `TARGET_METHOD | TARGET_CLASS | IS_REPEATABLE`
- **Constructor Signature**:
  ```php
  public function __construct(
      array|string $methods = ['GET', 'HEAD'],
      string $uri = '',
      ?string $name = null,
      array|string $middleware = [],
      array|string $withoutMiddleware = [],
      array $where = [],
      ?string $domain = null,
      array $defaults = [],
      ?bool $withTrashed = null,
      ?bool $scopeBindings = null,
      bool $withoutScopedBindings = false,
      bool $fallback = false
  )
  ```
- **Example**:
  ```php
  #[Route(methods: ['GET', 'POST'], uri: '/webhook', name: 'webhook')]
  public function handle() { ... }
  ```

### `#[Get]`
Shortcut for `GET` and `HEAD` requests.
- **Targets**: `TARGET_METHOD | IS_REPEATABLE`
- **Constructor Signature**:
  ```php
  public function __construct(
      string $uri = '',
      ?string $name = null,
      array|string $middleware = [],
      array|string $withoutMiddleware = [],
      array $where = [],
      ?string $domain = null,
      array $defaults = [],
      ?bool $withTrashed = null,
      ?bool $scopeBindings = null,
      bool $withoutScopedBindings = false
  )
  ```
- **Example**: `#[Get('/users', name: 'users.index')]`

### `#[Post]`
Shortcut for `POST` requests.
- **Targets**: `TARGET_METHOD | IS_REPEATABLE`
- **Example**: `#[Post('/users', name: 'users.store')]`

### `#[Put]`
Shortcut for `PUT` requests.
- **Targets**: `TARGET_METHOD | IS_REPEATABLE`
- **Example**: `#[Put('/users/{id}', name: 'users.update')]`

### `#[Patch]`
Shortcut for `PATCH` requests.
- **Targets**: `TARGET_METHOD | IS_REPEATABLE`
- **Example**: `#[Patch('/users/{id}')]`

### `#[Delete]`
Shortcut for `DELETE` requests.
- **Targets**: `TARGET_METHOD | IS_REPEATABLE`
- **Example**: `#[Delete('/users/{id}', name: 'users.destroy')]`

### `#[Options]`
Shortcut for `OPTIONS` requests.
- **Targets**: `TARGET_METHOD | IS_REPEATABLE`
- **Example**: `#[Options('/cors-preflight')]`

### `#[Any]`
Matches all HTTP verbs (`GET`, `HEAD`, `POST`, `PUT`, `PATCH`, `DELETE`, `OPTIONS`).
- **Targets**: `TARGET_METHOD | IS_REPEATABLE`
- **Example**: `#[Any('/gateway')]`

### `#[Fallback]`
Declares a fallback route (called when no other route matches).
- **Targets**: `TARGET_METHOD | IS_REPEATABLE`
- **Constructor Signature**:
  ```php
  public function __construct(
      string $uri = '{fallbackPlaceholder}',
      ?string $name = null,
      array|string $middleware = [],
      array|string $withoutMiddleware = [],
      ?string $domain = null,
      array $defaults = []
  )
  ```
- **Example**:
  ```php
  #[Fallback]
  public function missing() { return response()->view('errors.404', [], 404); }
  ```

---

## 2. Grouping, Prefix, Naming & Domain

### `#[Prefix]`
Sets URL prefix and optional name prefix.
- **Targets**: `TARGET_CLASS | TARGET_METHOD`
- **Signature**: `__construct(string $prefix, ?string $name = null)`
- **Example**:
  ```php
  #[Prefix('api/v1/orders', name: 'api.v1.orders.')]
  class OrderController extends Controller { ... }
  ```

### `#[RouteName]`
Sets or prefixes route name.
- **Targets**: `TARGET_CLASS | TARGET_METHOD`
- **Signature**: `__construct(string $name)`
- **Example**: `#[RouteName('admin.')]`

### `#[Domain]`
Restricts routes to a specific subdomain or domain.
- **Targets**: `TARGET_CLASS | TARGET_METHOD`
- **Signature**: `__construct(string $domain)`
- **Example**: `#[Domain('{tenant}.example.com')]`

---

## 3. Middleware & Security

### `#[Middleware]`
Attaches one or more middleware to the class or method.
- **Targets**: `TARGET_CLASS | TARGET_METHOD | IS_REPEATABLE`
- **Signature**: `__construct(array|string ...$middleware)`
- **Examples**:
  ```php
  #[Middleware('auth:sanctum')]
  #[Middleware(['verified', 'throttle:60,1'])]
  ```

### `#[WithoutMiddleware]`
Excludes middleware that was applied at class level or globally.
- **Targets**: `TARGET_CLASS | TARGET_METHOD | IS_REPEATABLE`
- **Signature**: `__construct(array|string ...$middleware)`
- **Example**:
  ```php
  #[Get('/health')]
  #[WithoutMiddleware('auth:sanctum')]
  public function health() { ... }
  ```

### `#[Can]`
Shortcut for policy authorization via `can:ability,model` middleware.
- **Targets**: `TARGET_CLASS | TARGET_METHOD | IS_REPEATABLE`
- **Signature**: `__construct(string $ability, array|string $models = [])`
- **Examples**:
  ```php
  #[Can('update', 'post')]             // translates to middleware 'can:update,post'
  #[Can('viewAny', 'App\Models\Post')] // translates to middleware 'can:viewAny,App\Models\Post'
  ```

---

## 4. Parameter Constraints (`where`)

### `#[WhereNumber]`
Restricts parameter(s) to digits `[0-9]+`.
- **Targets**: `TARGET_CLASS | TARGET_METHOD | IS_REPEATABLE`
- **Signature**: `__construct(array|string ...$parameters)`
- **Example**: `#[WhereNumber('id')]` or `#[WhereNumber('page', 'step')]`

### `#[WhereAlpha]`
Restricts parameter(s) to letters `[a-zA-Z]+`.
- **Targets**: `TARGET_CLASS | TARGET_METHOD | IS_REPEATABLE`
- **Signature**: `__construct(array|string ...$parameters)`
- **Example**: `#[WhereAlpha('locale')]`

### `#[WhereAlphaNumeric]`
Restricts parameter(s) to alphanumeric characters `[a-zA-Z0-9]+`.
- **Targets**: `TARGET_CLASS | TARGET_METHOD | IS_REPEATABLE`
- **Signature**: `__construct(array|string ...$parameters)`
- **Example**: `#[WhereAlphaNumeric('token')]`

### `#[WhereUuid]`
Restricts parameter(s) to valid UUID format.
- **Targets**: `TARGET_CLASS | TARGET_METHOD | IS_REPEATABLE`
- **Signature**: `__construct(array|string ...$parameters)`
- **Example**: `#[WhereUuid('uuid')]`

### `#[WhereUlid]`
Restricts parameter(s) to valid ULID format.
- **Targets**: `TARGET_CLASS | TARGET_METHOD | IS_REPEATABLE`
- **Signature**: `__construct(array|string ...$parameters)`
- **Example**: `#[WhereUlid('ulid')]`

### `#[WhereIn]`
Restricts parameter to a list of allowed values.
- **Targets**: `TARGET_CLASS | TARGET_METHOD | IS_REPEATABLE`
- **Signature**: `__construct(string $parameter, array $values)`
- **Example**: `#[WhereIn('status', ['draft', 'published', 'archived'])]`

### `#[Where]`
Generic regex constraint.
- **Targets**: `TARGET_CLASS | TARGET_METHOD | IS_REPEATABLE`
- **Signature**: `__construct(array|string $paramOrArray, ?string $pattern = null)`
- **Examples**:
  ```php
  #[Where('slug', '[a-z0-9-]+')]
  #[Where(['year' => '[0-9]{4}', 'month' => '[0-9]{2}'])]
  ```

---

## 5. Model Binding & Scope

### `#[WithTrashed]`
Allows implicit route model binding to retrieve soft-deleted models.
- **Targets**: `TARGET_CLASS | TARGET_METHOD`
- **Signature**: `__construct(bool $withTrashed = true)`
- **Example**:
  ```php
  #[Get('/users/{trashedUser}')]
  #[WithTrashed]
  public function restore(User $trashedUser) { ... }
  ```

### `#[ScopeBindings]`
Enables child model scoping to ensure nested models belong to parent model.
- **Targets**: `TARGET_CLASS | TARGET_METHOD`
- **Signature**: `__construct(bool $scopeBindings = true)`
- **Example**:
  ```php
  #[Get('/users/{user}/posts/{post}')]
  #[ScopeBindings]
  public function show(User $user, Post $post) { ... }
  ```

### `#[WithoutScopedBindings]`
Disables child model scoping.
- **Targets**: `TARGET_CLASS | TARGET_METHOD`
- **Signature**: `__construct(bool $withoutScopedBindings = true)`

### `#[Defaults]`
Sets default values for optional route parameters.
- **Targets**: `TARGET_CLASS | TARGET_METHOD | IS_REPEATABLE`
- **Signature**: `__construct(array|string $keyOrArray, mixed $value = null)`
- **Examples**:
  ```php
  #[Defaults(['format' => 'json'])]
  #[Defaults('version', 'v1')]
  ```

---

## 6. Resource Controllers

### `#[Resource]`
Registers standard Laravel web resource routes (index, create, store, show, edit, update, destroy).
- **Targets**: `TARGET_CLASS`
- **Signature**:
  ```php
  public function __construct(
      string $uri,
      ?string $name = null,
      array $only = [],
      array $except = [],
      array|string $names = [],
      array $parameters = [],
      bool $shallow = false,
      array|string $middleware = [],
      array|string $withoutMiddleware = [],
      ?string $domain = null,
      array $where = [],
      bool $isApi = false
  )
  ```
- **Example**:
  ```php
  #[Resource('photos', only: ['index', 'show', 'store'])]
  class PhotoController extends Controller { ... }
  ```

### `#[ApiResource]`
Registers API resource routes (excludes `create` and `edit`).
- **Targets**: `TARGET_CLASS`
- **Signature**: Matches `Resource` except `isApi` is permanently `true`.
- **Example**:
  ```php
  #[ApiResource('api/v1/articles', except: ['destroy'])]
  class ArticleController extends Controller { ... }
  ```
