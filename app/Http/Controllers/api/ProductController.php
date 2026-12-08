<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $data = Product::all();
        return response()->json(["data" => $data]);
    }

    public function index2($id)
    {
        $product = Product::where('id', $id)->firstOrFail();
        return response()->json(["data" => $product]);
    }

    public function insert() {}

    public function update() {}
}
