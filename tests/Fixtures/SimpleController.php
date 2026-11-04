<?php

namespace SoftmediaLabs\RouteAnnotation\Tests\Fixtures;

use SoftmediaLabs\RouteAnnotation\Attributes\Get;
use SoftmediaLabs\RouteAnnotation\Attributes\Post;

class SimpleController
{
    #[Get('/simple', name: 'simple.index')]
    public function index(): string
    {
        return 'simple index';
    }

    #[Post('/simple', name: 'simple.store')]
    public function store(): string
    {
        return 'simple store';
    }
}
