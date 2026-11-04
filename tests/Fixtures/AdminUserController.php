<?php

namespace Softmedia\RouteAnnotation\Tests\Fixtures;

use Softmedia\RouteAnnotation\Attributes\Can;
use Softmedia\RouteAnnotation\Attributes\Defaults;
use Softmedia\RouteAnnotation\Attributes\Delete;
use Softmedia\RouteAnnotation\Attributes\Domain;
use Softmedia\RouteAnnotation\Attributes\Get;
use Softmedia\RouteAnnotation\Attributes\Middleware;
use Softmedia\RouteAnnotation\Attributes\Prefix;
use Softmedia\RouteAnnotation\Attributes\Put;
use Softmedia\RouteAnnotation\Attributes\WhereIn;
use Softmedia\RouteAnnotation\Attributes\WhereNumber;
use Softmedia\RouteAnnotation\Attributes\WithoutMiddleware;
use Softmedia\RouteAnnotation\Attributes\WithTrashed;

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
