<?php

namespace Softmedia\RouteAnnotation\Tests;

use PHPUnit\Framework\TestCase as PhpUnitTestCase;
use Softmedia\RouteAnnotation\Attributes\Any;
use Softmedia\RouteAnnotation\Attributes\ApiResource;
use Softmedia\RouteAnnotation\Attributes\Can;
use Softmedia\RouteAnnotation\Attributes\Defaults;
use Softmedia\RouteAnnotation\Attributes\Delete;
use Softmedia\RouteAnnotation\Attributes\Domain;
use Softmedia\RouteAnnotation\Attributes\Fallback;
use Softmedia\RouteAnnotation\Attributes\Get;
use Softmedia\RouteAnnotation\Attributes\Middleware;
use Softmedia\RouteAnnotation\Attributes\Options;
use Softmedia\RouteAnnotation\Attributes\Patch;
use Softmedia\RouteAnnotation\Attributes\Post;
use Softmedia\RouteAnnotation\Attributes\Prefix;
use Softmedia\RouteAnnotation\Attributes\Put;
use Softmedia\RouteAnnotation\Attributes\Resource;
use Softmedia\RouteAnnotation\Attributes\Route;
use Softmedia\RouteAnnotation\Attributes\RouteName;
use Softmedia\RouteAnnotation\Attributes\ScopeBindings;
use Softmedia\RouteAnnotation\Attributes\Where;
use Softmedia\RouteAnnotation\Attributes\WhereAlpha;
use Softmedia\RouteAnnotation\Attributes\WhereAlphaNumeric;
use Softmedia\RouteAnnotation\Attributes\WhereIn;
use Softmedia\RouteAnnotation\Attributes\WhereNumber;
use Softmedia\RouteAnnotation\Attributes\WhereUlid;
use Softmedia\RouteAnnotation\Attributes\WhereUuid;
use Softmedia\RouteAnnotation\Attributes\WithoutMiddleware;
use Softmedia\RouteAnnotation\Attributes\WithoutScopedBindings;
use Softmedia\RouteAnnotation\Attributes\WithTrashed;

class AttributesTest extends PhpUnitTestCase
{
    public function test_route_attribute_instantiation(): void
    {
        $route = new Route(
            methods: ['GET', 'POST'],
            uri: '/users',
            name: 'users.index',
            middleware: ['auth'],
            withoutMiddleware: ['guest'],
            where: ['id' => '[0-9]+'],
            domain: 'api.example.com',
            defaults: ['page' => 1],
            withTrashed: true,
            scopeBindings: true,
            withoutScopedBindings: false,
            fallback: false
        );

        $this->assertSame(['GET', 'POST'], $route->methods);
        $this->assertSame('/users', $route->uri);
        $this->assertSame('users.index', $route->name);
        $this->assertSame(['auth'], $route->middleware);
        $this->assertSame(['guest'], $route->withoutMiddleware);
        $this->assertSame(['id' => '[0-9]+'], $route->where);
        $this->assertSame('api.example.com', $route->domain);
        $this->assertSame(['page' => 1], $route->defaults);
        $this->assertTrue($route->withTrashed);
        $this->assertTrue($route->scopeBindings);
        $this->assertFalse($route->fallback);
    }

    public function test_http_verb_attributes(): void
    {
        $get = new Get('/get-test', 'get.test');
        $this->assertSame(['GET', 'HEAD'], $get->methods);
        $this->assertSame('/get-test', $get->uri);

        $post = new Post('/post-test');
        $this->assertSame(['POST'], $post->methods);

        $put = new Put('/put-test');
        $this->assertSame(['PUT'], $put->methods);

        $patch = new Patch('/patch-test');
        $this->assertSame(['PATCH'], $patch->methods);

        $delete = new Delete('/delete-test');
        $this->assertSame(['DELETE'], $delete->methods);

        $options = new Options('/options-test');
        $this->assertSame(['OPTIONS'], $options->methods);

        $any = new Any('/any-test');
        $this->assertSame(['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'], $any->methods);

        $fallback = new Fallback;
        $this->assertTrue($fallback->fallback);
        $this->assertSame(['fallbackPlaceholder' => '.*'], $fallback->where);
    }

    public function test_modifier_attributes(): void
    {
        $prefix = new Prefix('api/v1', 'api.');
        $this->assertSame('api/v1', $prefix->prefix);
        $this->assertSame('api.', $prefix->name);

        $routeName = new RouteName('admin.users.');
        $this->assertSame('admin.users.', $routeName->name);

        $domain = new Domain('sub.domain.com');
        $this->assertSame('sub.domain.com', $domain->domain);

        $middlewareSingle = new Middleware('auth');
        $this->assertSame(['auth'], $middlewareSingle->middleware);

        $middlewareMulti = new Middleware(['auth', 'verified'], 'throttle:60,1');
        $this->assertSame(['auth', 'verified', 'throttle:60,1'], $middlewareMulti->middleware);

        $withoutMiddleware = new WithoutMiddleware(['guest', 'csrf']);
        $this->assertSame(['guest', 'csrf'], $withoutMiddleware->middleware);

        $defaultsArray = new Defaults(['page' => 1]);
        $this->assertSame(['page' => 1], $defaultsArray->defaults);

        $defaultsKeyVal = new Defaults('locale', 'id');
        $this->assertSame(['locale' => 'id'], $defaultsKeyVal->defaults);

        $withTrashed = new WithTrashed;
        $this->assertTrue($withTrashed->withTrashed);

        $scopeBindings = new ScopeBindings;
        $this->assertTrue($scopeBindings->scopeBindings);

        $withoutScopeBindings = new WithoutScopedBindings;
        $this->assertTrue($withoutScopeBindings->withoutScopedBindings);

        $can = new Can('update', 'post');
        $this->assertSame('can:update,post', $can->middleware);

        $canMultiple = new Can('view', ['post', 'comment']);
        $this->assertSame('can:view,post,comment', $canMultiple->middleware);
    }

    public function test_where_attributes(): void
    {
        $where = new Where('slug', '[a-z-]+');
        $this->assertSame(['slug' => '[a-z-]+'], $where->where);

        $whereArray = new Where(['id' => '[0-9]+', 'name' => '[a-z]+']);
        $this->assertSame(['id' => '[0-9]+', 'name' => '[a-z]+'], $whereArray->where);

        $whereNumber = new WhereNumber('id', ['page', 'step']);
        $this->assertSame(['id', 'page', 'step'], $whereNumber->parameters);

        $whereAlpha = new WhereAlpha('name');
        $this->assertSame(['name'], $whereAlpha->parameters);

        $whereAlphaNumeric = new WhereAlphaNumeric('code');
        $this->assertSame(['code'], $whereAlphaNumeric->parameters);

        $whereUuid = new WhereUuid('uuid');
        $this->assertSame(['uuid'], $whereUuid->parameters);

        $whereUlid = new WhereUlid('ulid');
        $this->assertSame(['ulid'], $whereUlid->parameters);

        $whereIn = new WhereIn('status', ['active', 'inactive']);
        $this->assertSame('status', $whereIn->parameter);
        $this->assertSame(['active', 'inactive'], $whereIn->values);
    }

    public function test_resource_attributes(): void
    {
        $resource = new Resource(
            uri: 'posts',
            name: 'posts',
            only: ['index', 'show'],
            middleware: ['auth']
        );
        $this->assertSame('posts', $resource->uri);
        $this->assertSame(['index', 'show'], $resource->only);
        $this->assertFalse($resource->isApi);

        $apiResource = new ApiResource(
            uri: 'comments',
            shallow: true
        );
        $this->assertSame('comments', $apiResource->uri);
        $this->assertTrue($apiResource->isApi);
        $this->assertTrue($apiResource->shallow);
    }
}
