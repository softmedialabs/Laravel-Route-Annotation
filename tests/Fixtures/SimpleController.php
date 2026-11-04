<?php

namespace Softmedia\RouteAnnotation\Tests\Fixtures;

use Softmedia\RouteAnnotation\Attributes\Get;
use Softmedia\RouteAnnotation\Attributes\Post;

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
