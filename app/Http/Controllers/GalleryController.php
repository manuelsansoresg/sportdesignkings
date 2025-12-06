<?php

namespace App\Http\Controllers;

use App\Models\Image;

class GalleryController extends Controller
{
    public function index()
    {
        $q = request('q');
        $images = Image::with('category')
            ->when($q, function($query) use ($q) {
                $query->where(function($q2) use ($q) {
                    $q2->where('title', 'like', "%$q%")
                        ->orWhere('subtitle', 'like', "%$q%");
                })->orWhereHas('category', function($qc) use ($q) {
                    $qc->where('name', 'like', "%$q%");
                });
            })
            ->latest()
            ->paginate(100)
            ->appends(['q' => $q]);

        return view('gallery.index', compact('images', 'q'));
    }

    public function show(Image $image)
    {
        return view('gallery.show', compact('image'));
    }
}
