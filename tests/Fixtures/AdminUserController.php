<?php

namespace SoftmediaLabs\RouteAnnotation\Tests\Fixtures;

use SoftmediaLabs\RouteAnnotation\Attributes\Can;
use SoftmediaLabs\RouteAnnotation\Attributes\Defaults;
use SoftmediaLabs\RouteAnnotation\Attributes\Delete;
use SoftmediaLabs\RouteAnnotation\Attributes\Domain;
use SoftmediaLabs\RouteAnnotation\Attributes\Get;
use SoftmediaLabs\RouteAnnotation\Attributes\Middleware;
use SoftmediaLabs\RouteAnnotation\Attributes\Prefix;
use SoftmediaLabs\RouteAnnotation\Attributes\Put;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereIn;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereNumber;
use SoftmediaLabs\RouteAnnotation\Attributes\WithoutMiddleware;
use SoftmediaLabs\RouteAnnotation\Attributes\WithTrashed;

#[Prefix('admin/users', name: 'admin.users.')]
#[Middleware(['auth', 'admin'])]
#[WhereNumber('id')]
#[Domain('admin.example.com')]
class AdminUserController
{
    #[Get('/', name: 'index')]
    #[Defaults(['page' => 1])]
    public function index(): string
    {
        return 'admin users list';
    }

    #[Get('/{id}', name: 'show')]
    #[WithTrashed]
    public function show(int $id): string
    {
        return 'admin user '.$id;
    }

    #[Put('/{id}', name: 'update')]
    #[WithoutMiddleware('admin')]
    public function update(int $id): string
    {
        return 'update user '.$id;
    }

    #[Delete('/{id}', name: 'destroy')]
    #[Can('delete', 'user')]
    public function destroy(int $id): string
    {
        return 'delete user '.$id;
    }

    #[Get('/status/{status}')]
    #[WhereIn('status', ['pending', 'banned'])]
    public function filterByStatus(string $status): string
    {
        return 'status: '.$status;
    }
}
