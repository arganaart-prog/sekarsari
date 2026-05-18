<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Services\HtmlSanitizer;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminArticleController extends Controller
{
    public function __construct(
        private ImageService $imageService,
        private HtmlSanitizer $htmlSanitizer,
    ) {}

    public function index()
    {
        $articles = Article::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'nullable|string|max:255',
            'content'      => 'required|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'author'       => 'nullable|string|max:255',
            'read_time'    => 'nullable|string|max:255',
            'is_published' => 'nullable',
        ]);

        $validated['content'] = $this->htmlSanitizer->clean($validated['content']);
        $validated['slug'] = Str::slug($validated['title']);
        
        // Ensure unique slug
        $count = 1;
        while (Article::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . $count++;
        }

        $validated['is_published'] = $request->has('is_published');
        
        if ($request->hasFile('image')) {
            $validated['image'] = $this->imageService->upload($request->file('image'), 'articles');
        }

        Article::create($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'nullable|string|max:255',
            'content'      => 'required|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'author'       => 'nullable|string|max:255',
            'read_time'    => 'nullable|string|max:255',
            'is_published' => 'nullable',
        ]);

        $validated['content'] = $this->htmlSanitizer->clean($validated['content']);

        if ($article->title !== $validated['title']) {
            $validated['slug'] = Str::slug($validated['title']);
            $count = 1;
            while (Article::where('slug', $validated['slug'])->where('id', '!=', $article->id)->exists()) {
                $validated['slug'] = Str::slug($validated['title']) . '-' . $count++;
            }
        }

        $validated['is_published'] = $request->has('is_published');

        if ($request->hasFile('image')) {
            $this->imageService->delete($article->image);
            $validated['image'] = $this->imageService->upload($request->file('image'), 'articles');
        }

        $article->update($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui');
    }

    public function destroy(Article $article)
    {
        $this->imageService->delete($article->image);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus');
    }
}
