<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use SoftmediaLabs\RouteAnnotation\Attributes\Get;
use SoftmediaLabs\RouteAnnotation\Attributes\Middleware;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereAlpha;

class ShowUserProfileController extends Controller
{
    #[Get('/users/by-username/{username}', name: 'users.by_username')]
    #[WhereAlpha('username')]
    #[Middleware('auth')]
    public function __invoke(Request $request, string $username): JsonResponse
    {
        return response()->json([
            'username' => $username,
        ]);
    }
}
