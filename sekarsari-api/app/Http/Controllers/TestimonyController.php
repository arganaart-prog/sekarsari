<?php

namespace App\Http\Controllers;

use App\Models\Testimony;
use Illuminate\Http\Request;

class TestimonyController extends Controller
{
    /**
     * Display a listing of the resource for API.
     */
    public function index()
    {
        $testimonials = Testimony::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($testimonials);
    }
}
