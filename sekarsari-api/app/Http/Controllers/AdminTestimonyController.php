<?php

namespace App\Http\Controllers;

use App\Models\Testimony;
use App\Services\ImageService;
use Illuminate\Http\Request;

class AdminTestimonyController extends Controller
{
    public function __construct(
        private ImageService $imageService
    ) {}

    public function index()
    {
        $testimonials = Testimony::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'product_name' => 'nullable|string|max:255',
            'text'         => 'required|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'rating'       => 'required|integer|min:1|max:5',
            'is_active'    => 'nullable',
        ]);

        $validated['is_active'] = $request->has('is_active');
        
        if ($request->hasFile('image')) {
            $validated['image'] = $this->imageService->upload($request->file('image'), 'testimonials');
        }

        Testimony::create($validated);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil ditambahkan');
    }

    public function edit(Testimony $testimony)
    {
        return view('admin.testimonials.edit', compact('testimony'));
    }

    public function update(Request $request, Testimony $testimony)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'product_name' => 'nullable|string|max:255',
            'text'         => 'required|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'rating'       => 'required|integer|min:1|max:5',
            'is_active'    => 'nullable',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $this->imageService->delete($testimony->image);
            $validated['image'] = $this->imageService->upload($request->file('image'), 'testimonials');
        }

        $testimony->update($validated);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil diperbarui');
    }

    public function destroy(Testimony $testimony)
    {
        $this->imageService->delete($testimony->image);
        $testimony->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil dihapus');
    }
}
