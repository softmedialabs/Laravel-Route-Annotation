<?php

namespace Softmedia\RouteAnnotation\Tests\Fixtures;

use Softmedia\RouteAnnotation\Attributes\Get;
use Softmedia\RouteAnnotation\Attributes\Middleware;
use Softmedia\RouteAnnotation\Attributes\Resource;

#[Resource('posts', name: 'posts', only: ['index', 'show'])]
#[Middleware('auth')]
class PostResourceController
{
    public function index(): string
    {
        return 'posts index';
    }

    public function show(int $id): string
    {
        return 'post '.$id;
    }

    #[Get('/posts/trending', name: 'posts.trending')]
    public function trending(): string
    {
        return 'trending posts';
    }
}
