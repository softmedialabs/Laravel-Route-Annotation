<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Softmedia\RouteAnnotation\Attributes\Get;
use Softmedia\RouteAnnotation\Attributes\Middleware;
use Softmedia\RouteAnnotation\Attributes\WhereAlpha;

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
