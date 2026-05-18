<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Services\ImageService;
use Illuminate\Http\Request;

class AdminGalleryController extends Controller
{
    public function __construct(
        private ImageService $imageService
    ) {}

    public function index()
    {
        $galleries = Gallery::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'    => 'nullable|string|max:255',
            'category' => 'required|string|max:255',
            'image'    => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->imageService->upload($request->file('image'), 'gallery');
        }

        Gallery::create($validated);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title'    => 'nullable|string|max:255',
            'category' => 'required|string|max:255',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        if ($request->hasFile('image')) {
            $this->imageService->delete($gallery->image);
            $validated['image'] = $this->imageService->upload($request->file('image'), 'gallery');
        }

        $gallery->update($validated);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil diperbarui');
    }

    public function destroy(Gallery $gallery)
    {
        $this->imageService->delete($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil dihapus');
    }
}
