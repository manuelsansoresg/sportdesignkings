<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Image;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ImageController extends Controller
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
        return view('admin.images.index', compact('images', 'q'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.images.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:4096'],
        ]);

        $file = $request->file('image');
        $dir = public_path('images');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filename = uniqid().'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
        $file->move($dir, $filename);
        $path = 'images/'.$filename;
        Image::create([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'path' => $path,
        ]);

        return redirect()->route('admin.images.index')->with('status', 'Imagen creada');
    }

    public function edit(Image $image)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.images.edit', compact('image', 'categories'));
    }

    public function update(Request $request, Image $image)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('image')) {
            if ($image->path && is_file(public_path($image->path))) {
                @unlink(public_path($image->path));
            }
            $file = $request->file('image');
            $dir = public_path('images');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = uniqid().'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $image->path = 'images/'.$filename;
        }

        $image->category_id = $data['category_id'];
        $image->title = $data['title'];
        $image->subtitle = $data['subtitle'] ?? null;
        $image->save();

        return redirect()->route('admin.images.index')->with('status', 'Imagen actualizada');
    }

    public function destroy(Image $image)
    {
        if ($image->path && is_file(public_path($image->path))) {
            @unlink(public_path($image->path));
        }
        $image->delete();
        return redirect()->route('admin.images.index')->with('status', 'Imagen eliminada');
    }

    public function show(Image $image)
    {
        return view('admin.images.show', compact('image'));
    }
}
