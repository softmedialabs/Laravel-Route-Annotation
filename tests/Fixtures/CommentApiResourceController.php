<?php

namespace SoftmediaLabs\RouteAnnotation\Tests\Fixtures;

use SoftmediaLabs\RouteAnnotation\Attributes\ApiResource;

#[ApiResource('comments', except: ['destroy'])]
class CommentApiResourceController
{
    public function index(): string
    {
        return 'comments index';
    }

    public function store(): string
    {
        return 'store comment';
    }

    public function show(int $id): string
    {
        return 'comment '.$id;
    }

    public function update(int $id): string
    {
        return 'update comment';
    }
}
