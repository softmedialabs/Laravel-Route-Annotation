<?php

namespace SoftmediaLabs\RouteAnnotation\Tests\Fixtures;

use SoftmediaLabs\RouteAnnotation\Attributes\Get;
use SoftmediaLabs\RouteAnnotation\Attributes\Middleware;
use SoftmediaLabs\RouteAnnotation\Attributes\Resource;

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
