<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use SoftmediaLabs\RouteAnnotation\Attributes\Get;
use SoftmediaLabs\RouteAnnotation\Attributes\Middleware;
use SoftmediaLabs\RouteAnnotation\Attributes\Resource;

#[Resource('photos', names: ['index' => 'photos.index', 'show' => 'photos.show'])]
#[Middleware(['web', 'auth'])]
class PhotoController extends Controller
{
    public function index(): View
    {
        return view('photos.index', [
            'photos' => Photo::latest()->get(),
        ]);
    }

    public function show(Photo $photo): View
    {
        return view('photos.show', compact('photo'));
    }

    public function store(Request $request): RedirectResponse
    {
        // ...
        return redirect()->route('photos.index');
    }

    // Additional custom routes work seamlessly on the same resource controller:
    #[Get('/photos/trending', name: 'photos.trending')]
    public function trending(): View
    {
        return view('photos.trending', [
            'photos' => Photo::orderBy('views', 'desc')->limit(10)->get(),
        ]);
    }
}
