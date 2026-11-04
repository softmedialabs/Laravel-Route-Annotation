---
name: route-annotation
description: Comprehensive guide and instructions for creating, editing, and debugging Laravel controllers using PHP 8 Route Annotation attributes instead of traditional route files.
---

# Route Annotation Agent Skill

Use this skill whenever you are asked to:
- Create or update Laravel controllers and their endpoints
- Add new API routes or web routes
- Refactor routes to use controller-level PHP 8 Attributes
- Debug route registration, middleware, or parameter bindings

---

## 📚 Skill References & Examples

Before modifying or creating controllers, refer to the following specialized documentation:
- **[Attributes Catalog](references/attributes-catalog.md)**: Exhaustive catalog of every attribute, constructor parameters, types, targets, and defaults.
- **[Laravel Routing Comparison](references/laravel-comparison.md)**: Side-by-side mapping between `routes/web.php` syntax and Route Annotation attributes.
- **[Troubleshooting & Anti-Patterns](references/troubleshooting.md)**: Common agent mistakes, prefix normalization gotchas, and debugging procedures.
- **[REST API CRUD Example](examples/api-crud-controller.php)**: Complete production-ready REST API controller with request validation, model binding, soft deletes, and policies.
- **[Web Resource Example](examples/web-resource-controller.php)**: Resource controller using `#[Resource]` combined with custom endpoint routes.
- **[Invokable Controller Example](examples/invokable-controller.php)**: Single action `__invoke()` controller.

---

## ⚡ Execution Workflow for Agents

When implementing or editing routes, execute the following 4-step workflow:

### Step 1: Analyze Scope & Route Hierarchy
- Identify if the controller shares a common URL prefix, route name prefix, domain, or middleware.
- **Class-Level**: Use `#[Prefix('api/v1/posts', name: 'api.v1.posts.')]`, `#[Middleware(['api', 'auth:sanctum'])]`, `#[WhereNumber('id')]`.
- **Resource Controller**: If standard REST actions are used, use `#[Resource('photos')]` or `#[ApiResource('photos')]`.

### Step 2: Declare Public Method Routes
- Place verb attributes on `public` methods: `#[Get]`, `#[Post]`, `#[Put]`, `#[Patch]`, `#[Delete]`, `#[Options]`, `#[Any]`, `#[Fallback]`.
- Provide relative URIs (e.g. `'/'`, `'/{id}'`) that concatenate cleanly with class prefixes.
- Provide a clear route name (e.g. `name: 'index'`).
- Apply parameter constraints (`#[WhereNumber]`, `#[WhereUuid]`, `#[WhereIn]`).
- Apply authorization (`#[Can('update', 'post')]`).

### Step 3: Ensure Strict Anti-Pattern Adherence
1. **NEVER touch route files**: Do NOT register annotated controllers in `routes/web.php` or `routes/api.php`.
2. **Import every attribute**: Always include `use SoftmediaLabs\RouteAnnotation\Attributes\*`.
3. **Only public methods**: Attributes on `protected` or `private` methods are ignored by the scanner.

### Step 4: Verification
Always run verification commands after writing or updating annotated controllers:
```bash
# 1. Inspect annotated routes table
php artisan route-annotation:list

# 2. Verify in Laravel router collection
php artisan route:list --path=your-uri

# 3. Run test suite
php artisan test --compact
```
