<?php

namespace SoftmediaLabs\RouteAnnotation\Tests;

use PHPUnit\Framework\TestCase as PhpUnitTestCase;
use SoftmediaLabs\RouteAnnotation\Scanner\ClassFinder;
use SoftmediaLabs\RouteAnnotation\Scanner\ControllerScanner;
use SoftmediaLabs\RouteAnnotation\Tests\Fixtures\AbstractController;
use SoftmediaLabs\RouteAnnotation\Tests\Fixtures\AdminUserController;
use SoftmediaLabs\RouteAnnotation\Tests\Fixtures\CommentApiResourceController;
use SoftmediaLabs\RouteAnnotation\Tests\Fixtures\PostResourceController;
use SoftmediaLabs\RouteAnnotation\Tests\Fixtures\SimpleController;
use SoftmediaLabs\RouteAnnotation\Tests\Fixtures\SpecialRoutesController;

class ScannerTest extends PhpUnitTestCase
{
    protected ControllerScanner $scanner;

    protected ClassFinder $finder;

    protected function setUp(): void
    {
        parent::setUp();
        $this->scanner = new ControllerScanner;
        $this->finder = new ClassFinder;
    }

    public function test_class_finder_finds_fixture_classes(): void
    {
        $fixturesDir = __DIR__.'/Fixtures';
        $classes = $this->finder->findClasses([$fixturesDir]);

        $this->assertContains(SimpleController::class, $classes);
        $this->assertContains(AdminUserController::class, $classes);
        $this->assertContains(PostResourceController::class, $classes);
        $this->assertContains(CommentApiResourceController::class, $classes);
        $this->assertContains(SpecialRoutesController::class, $classes);
    }

    public function test_abstract_class_is_ignored_by_controller_scanner(): void
    {
        $result = $this->scanner->scanClass(AbstractController::class);
        $this->assertNull($result);
    }

    public function test_simple_controller_scanning(): void
    {
        $result = $this->scanner->scanClass(SimpleController::class);

        $this->assertNotNull($result);
        $this->assertCount(2, $result->routes);
        $this->assertEmpty($result->resources);

        $getRoute = $result->routes[0];
        $this->assertSame(['GET', 'HEAD'], $getRoute->methods);
        $this->assertSame('simple', $getRoute->uri);
        $this->assertSame('simple.index', $getRoute->name);
        $this->assertSame('index', $getRoute->action);

        $postRoute = $result->routes[1];
        $this->assertSame(['POST'], $postRoute->methods);
        $this->assertSame('simple', $postRoute->uri);
        $this->assertSame('simple.store', $postRoute->name);
        $this->assertSame('store', $postRoute->action);
    }

    public function test_admin_user_controller_with_all_modifiers(): void
    {
        $result = $this->scanner->scanClass(AdminUserController::class);

        $this->assertNotNull($result);
        $this->assertCount(5, $result->routes);

        // 1. index
        $index = $result->routes[0];
        $this->assertSame('admin/users', $index->uri);
        $this->assertSame('admin.users.index', $index->name);
        $this->assertSame(['auth', 'admin'], $index->middleware);
        $this->assertSame('admin.example.com', $index->domain);
        $this->assertSame(['id' => '[0-9]+'], $index->wheres);
        $this->assertSame(['page' => 1], $index->defaults);

        // 2. show (withTrashed)
        $show = $result->routes[1];
        $this->assertSame('admin/users/{id}', $show->uri);
        $this->assertSame('admin.users.show', $show->name);
        $this->assertTrue($show->withTrashed);

        // 3. update (withoutMiddleware)
        $update = $result->routes[2];
        $this->assertSame('admin/users/{id}', $update->uri);
        $this->assertSame(['admin'], $update->withoutMiddleware);

        // 4. destroy (Can attribute)
        $destroy = $result->routes[3];
        $this->assertSame('admin/users/{id}', $destroy->uri);
        $this->assertContains('can:delete,user', $destroy->middleware);

        // 5. filterByStatus (WhereIn)
        $filter = $result->routes[4];
        $this->assertSame('admin/users/status/{status}', $filter->uri);
        $this->assertSame(['status' => ['pending', 'banned']], $filter->whereIns);
    }

    public function test_resource_and_api_resource_controller(): void
    {
        $postResult = $this->scanner->scanClass(PostResourceController::class);
        $this->assertNotNull($postResult);
        $this->assertCount(1, $postResult->resources);
        $this->assertCount(1, $postResult->routes); // custom trending route

        $resource = $postResult->resources[0];
        $this->assertSame('posts', $resource->uri);
        $this->assertSame('posts', $resource->name);
        $this->assertSame(['index', 'show'], $resource->only);
        $this->assertSame(['auth'], $resource->middleware);
        $this->assertFalse($resource->isApi);

        $trendingRoute = $postResult->routes[0];
        $this->assertSame('posts/trending', $trendingRoute->uri);
        $this->assertSame('posts.trending', $trendingRoute->name);

        $commentResult = $this->scanner->scanClass(CommentApiResourceController::class);
        $this->assertNotNull($commentResult);
        $this->assertCount(1, $commentResult->resources);

        $apiResource = $commentResult->resources[0];
        $this->assertSame('comments', $apiResource->uri);
        $this->assertTrue($apiResource->isApi);
        $this->assertSame(['destroy'], $apiResource->except);
    }

    public function test_special_routes_and_multiple_attributes(): void
    {
        $result = $this->scanner->scanClass(SpecialRoutesController::class);
        $this->assertNotNull($result);

        // WizardStep1 has 2 route definitions (Get and Post)
        $step1Routes = array_values(array_filter($result->routes, fn ($r) => $r->action === 'wizardStep1'));
        $this->assertCount(2, $step1Routes);
        $this->assertSame(['GET', 'HEAD'], $step1Routes[0]->methods);
        $this->assertSame(['POST'], $step1Routes[1]->methods);
        $this->assertSame('wizard/step-1', $step1Routes[0]->uri);
        $this->assertSame('wizard.step1', $step1Routes[0]->name);

        // UUID
        $uuidRoute = current(array_filter($result->routes, fn ($r) => $r->action === 'byUuid'));
        $this->assertArrayHasKey('uuid', $uuidRoute->wheres);
        $this->assertMatchesRegularExpression('/'.$uuidRoute->wheres['uuid'].'/', '123e4567-e89b-12d3-a456-426614174000');

        // ULID
        $ulidRoute = current(array_filter($result->routes, fn ($r) => $r->action === 'byUlid'));
        $this->assertArrayHasKey('ulid', $ulidRoute->wheres);
        $this->assertMatchesRegularExpression('/'.$ulidRoute->wheres['ulid'].'/', '01ARZ3NDEKTSV4RRFFQ69G5FAV');

        // Alpha
        $alphaRoute = current(array_filter($result->routes, fn ($r) => $r->action === 'byAlpha'));
        $this->assertSame('[a-zA-Z]+', $alphaRoute->wheres['slug']);

        // AlphaNumeric + ScopeBindings
        $codeRoute = current(array_filter($result->routes, fn ($r) => $r->action === 'byAlphaNumeric'));
        $this->assertSame('[a-zA-Z0-9]+', $codeRoute->wheres['code']);
        $this->assertTrue($codeRoute->scopeBindings);

        // Fallback
        $fallbackRoute = current(array_filter($result->routes, fn ($r) => $r->action === 'missing'));
        $this->assertTrue($fallbackRoute->fallback);
    }
}
