<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource for public API.
     */
    public function index()
    {
        $galleries = Gallery::orderBy('created_at', 'desc')->get();

        return response()->json($galleries);
    }
}
