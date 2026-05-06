<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource for API.
     */
    public function index()
    {
        $articles = Article::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($articles);
    }

    /**
     * Display the specified resource for API.
     */
    public function show($slug)
    {
        $article = Article::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Ambil artikel terkait (kategori yang sama, kecualikan artikel saat ini)
        $related = Article::where('is_published', true)
            ->where('slug', '!=', $slug)
            ->where('category', $article->category)
            ->limit(3)
            ->get();

        // Jika kurang dari 3, ambil artikel terbaru lainnya
        if ($related->count() < 3) {
            $latest = Article::where('is_published', true)
                ->where('slug', '!=', $slug)
                ->whereNotIn('id', $related->pluck('id'))
                ->limit(3 - $related->count())
                ->get();
            $related = $related->merge($latest);
        }

        return response()->json([
            'article' => $article,
            'related' => $related
        ]);
    }
}
