<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Produto $produto)
    {
        return $produto->reviews;
    }

    public function store(Request $request, Produto $produto)
    {
        $review = $produto->reviews()->create($request->all());

        return response()->json($review, 201);
    }
}
