<?php

namespace SoftmediaLabs\RouteAnnotation\Tests;

use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use SoftmediaLabs\RouteAnnotation\RouteRegistrar;
use SoftmediaLabs\RouteAnnotation\Scanner\ControllerScanner;
use SoftmediaLabs\RouteAnnotation\Tests\Fixtures\AdminUserController;
use SoftmediaLabs\RouteAnnotation\Tests\Fixtures\CommentApiResourceController;
use SoftmediaLabs\RouteAnnotation\Tests\Fixtures\PostResourceController;
use SoftmediaLabs\RouteAnnotation\Tests\Fixtures\SimpleController;
use SoftmediaLabs\RouteAnnotation\Tests\Fixtures\SpecialRoutesController;

class RouteRegistrarTest extends TestCase
{
    protected Router $router;

    protected RouteRegistrar $registrar;

    protected ControllerScanner $scanner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->router = $this->app->make(Router::class);
        $this->registrar = new RouteRegistrar($this->router);
        $this->scanner = new ControllerScanner;
    }

    public function test_simple_routes_registration(): void
    {
        $scanResult = $this->scanner->scanClass(SimpleController::class);
        $this->assertNotNull($scanResult);

        $this->registrar->register($scanResult);

        $route = $this->router->getRoutes()->getByName('simple.index');
        $this->assertInstanceOf(Route::class, $route);
        $this->assertSame('simple', $route->uri());
        $this->assertContains('GET', $route->methods());

        $storeRoute = $this->router->getRoutes()->getByName('simple.store');
        $this->assertInstanceOf(Route::class, $storeRoute);
        $this->assertSame('simple', $storeRoute->uri());
        $this->assertContains('POST', $storeRoute->methods());
    }

    public function test_admin_user_routes_registration_with_all_options(): void
    {
        $scanResult = $this->scanner->scanClass(AdminUserController::class);
        $this->assertNotNull($scanResult);

        $this->registrar->register($scanResult);

        $indexRoute = $this->router->getRoutes()->getByName('admin.users.index');
        $this->assertInstanceOf(Route::class, $indexRoute);
        $this->assertSame('admin/users', $indexRoute->uri());
        $this->assertSame('admin.example.com', $indexRoute->getDomain());
        $this->assertContains('auth', $indexRoute->gatherMiddleware());
        $this->assertContains('admin', $indexRoute->gatherMiddleware());
        $this->assertSame(1, $indexRoute->defaults['page']);

        $showRoute = $this->router->getRoutes()->getByName('admin.users.show');
        $this->assertInstanceOf(Route::class, $showRoute);
        $this->assertSame('admin/users/{id}', $showRoute->uri());
        $this->assertTrue($showRoute->allowsTrashedBindings());

        $updateRoute = $this->router->getRoutes()->getByName('admin.users.update');
        $this->assertInstanceOf(Route::class, $updateRoute);
        $this->assertContains('admin', $updateRoute->excludedMiddleware());

        $destroyRoute = $this->router->getRoutes()->getByName('admin.users.destroy');
        $this->assertInstanceOf(Route::class, $destroyRoute);
        $this->assertContains('can:delete,user', $destroyRoute->gatherMiddleware());
    }

    public function test_resource_routes_registration(): void
    {
        $scanResult = $this->scanner->scanClass(PostResourceController::class);
        $this->assertNotNull($scanResult);

        $this->registrar->register($scanResult);

        $postsIndex = $this->router->getRoutes()->getByName('posts.index');
        $this->assertInstanceOf(Route::class, $postsIndex);
        $this->assertSame('posts', $postsIndex->uri());
        $this->assertContains('auth', $postsIndex->gatherMiddleware());

        $postsShow = $this->router->getRoutes()->getByName('posts.show');
        $this->assertInstanceOf(Route::class, $postsShow);
        $this->assertSame('posts/{post}', $postsShow->uri());

        // posts.create should not exist because only index & show were specified
        $this->assertNull($this->router->getRoutes()->getByName('posts.create'));

        // Custom trending route
        $trending = $this->router->getRoutes()->getByName('posts.trending');
        $this->assertInstanceOf(Route::class, $trending);
        $this->assertSame('posts/trending', $trending->uri());
    }

    public function test_api_resource_registration(): void
    {
        $scanResult = $this->scanner->scanClass(CommentApiResourceController::class);
        $this->assertNotNull($scanResult);

        $this->registrar->register($scanResult);

        $this->assertNotNull($this->router->getRoutes()->getByName('comments.index'));
        $this->assertNotNull($this->router->getRoutes()->getByName('comments.store'));
        $this->assertNotNull($this->router->getRoutes()->getByName('comments.show'));
        $this->assertNotNull($this->router->getRoutes()->getByName('comments.update'));

        // destroy was excluded
        $this->assertNull($this->router->getRoutes()->getByName('comments.destroy'));
        // create and edit are never registered for ApiResource
        $this->assertNull($this->router->getRoutes()->getByName('comments.create'));
        $this->assertNull($this->router->getRoutes()->getByName('comments.edit'));
    }

    public function test_fallback_route_registration(): void
    {
        $scanResult = $this->scanner->scanClass(SpecialRoutesController::class);
        $this->assertNotNull($scanResult);

        $this->registrar->register($scanResult);

        $routes = $this->router->getRoutes()->getRoutes();
        $fallbackFound = false;

        foreach ($routes as $route) {
            if ($route->isFallback) {
                $fallbackFound = true;
                break;
            }
        }

        $this->assertTrue($fallbackFound);
    }
}
