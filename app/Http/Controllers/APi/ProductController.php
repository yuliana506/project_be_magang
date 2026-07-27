<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data Product',
            'data' => Product::all()
        ]);
    }
}