# Route Annotation Troubleshooting & Agent Anti-Patterns

This guide details common mistakes, agent anti-patterns, and troubleshooting steps when working with Route Annotations.

---

## 🚫 Common Agent Anti-Patterns

### 1. Modifying `routes/web.php` or `routes/api.php`
- **Mistake**: Adding `Route::get(...)` to route files when an annotated controller already exists or is being created.
- **Rule**: If a controller uses Route Annotation attributes, **never** add its routes to `routes/web.php` or `routes/api.php`. Route definitions are declared solely on the controller.

### 2. Putting Attributes on Protected or Private Methods
- **Mistake**: Adding `#[Get]` to a `protected` or `private` helper method.
- **Rule**: The scanner only registers `public` methods. Protected and private methods are ignored.

### 3. Missing Attribute Imports
- **Mistake**: Using `#[Get]` without `use SoftmediaLabs\RouteAnnotation\Attributes\Get;`.
- **Rule**: Always import every attribute used in the controller header.

### 4. Overcomplicating URI Prefixes
- **Mistake**:
  ```php
  #[Prefix('api/v1/posts')]
  class PostController {
      #[Get('/api/v1/posts')] // WRONG: duplicates prefix into /api/v1/posts/api/v1/posts
      public function index() { ... }
  }
  ```
- **Correction**:
  ```php
  #[Prefix('api/v1/posts')]
  class PostController {
      #[Get('/')] // CORRECT: results in /api/v1/posts
      public function index() { ... }
  }
  ```

### 5. Forgetting Trailing Dot on Name Prefix
- **Mistake**:
  ```php
  #[Prefix('admin', name: 'admin')]
  // and method:
  #[Get('/users', name: 'users.index')]
  ```
  Result: `admin.users.index` (automatically normalized by library), but explicitly using `'admin.'` is best practice:
  ```php
  #[Prefix('admin', name: 'admin.')]
  ```

---

## 🔍 Troubleshooting Commands

If a route is not showing up or returning a 404:

### Step 1: Inspect Annotation Scanner
```bash
php artisan route-annotation:list
```
If the route is missing from this table:
- Check if the controller file is in the configured scan path (`config('route-annotation.scan_paths')`).
- Check if the filename ends with `Controller.php` (or matches `config('route-annotation.patterns')`).
- Ensure the method is `public`.
- Ensure the class is not `abstract`.

### Step 2: Clear Caches
If changes to attributes are not reflected:
```bash
# Clear annotation cache
php artisan route-annotation:clear

# Clear Laravel route cache
php artisan route:clear
```

### Step 3: Verify Laravel Route Registration
```bash
php artisan route:list --path=your-path
```
This confirms that Laravel's router compiled and registered the route into its collection.
