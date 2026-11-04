<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Softmedia\RouteAnnotation\Attributes\Can;
use Softmedia\RouteAnnotation\Attributes\Delete;
use Softmedia\RouteAnnotation\Attributes\Get;
use Softmedia\RouteAnnotation\Attributes\Middleware;
use Softmedia\RouteAnnotation\Attributes\Patch;
use Softmedia\RouteAnnotation\Attributes\Post as HttpPost;
use Softmedia\RouteAnnotation\Attributes\Prefix;
use Softmedia\RouteAnnotation\Attributes\Put;
use Softmedia\RouteAnnotation\Attributes\WhereIn;
use Softmedia\RouteAnnotation\Attributes\WhereNumber;
use Softmedia\RouteAnnotation\Attributes\WithTrashed;

#[Prefix('api/v1/posts', name: 'api.v1.posts.')]
#[Middleware(['api', 'auth:sanctum'])]
#[WhereNumber('post')]
class PostApiController extends Controller
{
    #[Get('/', name: 'index')]
    public function index(): AnonymousResourceCollection
    {
        return PostResource::collection(Post::latest()->paginate());
    }

    #[HttpPost('/', name: 'store')]
    public function store(StorePostRequest $request): JsonResponse
    {
        $post = Post::create($request->validated());

        return (new PostResource($post))->response()->setStatusCode(201);
    }

    #[Get('/{post}', name: 'show')]
    #[WithTrashed] // Resolves soft-deleted posts
    public function show(Post $post): PostResource
    {
        return new PostResource($post);
    }

    #[Put('/{post}', name: 'update')]
    #[Can('update', 'post')]
    public function update(UpdatePostRequest $request, Post $post): PostResource
    {
        $post->update($request->validated());

        return new PostResource($post);
    }

    #[Delete('/{post}', name: 'destroy')]
    #[Can('delete', 'post')]
    public function destroy(Post $post): JsonResponse
    {
        $post->delete();

        return response()->json(['message' => 'Post deleted successfully']);
    }

    #[Patch('/{post}/status/{status}', name: 'update_status')]
    #[WhereIn('status', ['draft', 'published', 'archived'])]
    public function updateStatus(Post $post, string $status): JsonResponse
    {
        $post->update(['status' => $status]);

        return response()->json(['message' => "Post status changed to {$status}"]);
    }
}
