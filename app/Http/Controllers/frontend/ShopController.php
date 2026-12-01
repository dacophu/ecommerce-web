<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        // $data = Product::all();
        $data = Product::paginate(6);
        foreach ($data as $item) {
            $images = json_decode($item->hinhanh, true);
            $item->image = $images[0];
        }

        $categories = Category::all();
        $brands = Brand::all();
        return view('frontend.shop.shop', compact('data', 'categories', 'brands'));
    }

    public function search(Request $request)
    {
        $data = Product::where('name', 'LIKE', '%' . $request->keyWord . '%')->get();
        foreach ($data as $item) {
            $images = json_decode($item->hinhanh, true);
            $item->image = $images[0];
        }
        $categories = Category::all();
        $brands = Brand::all();
        return view('frontend.shop.shop', compact('data', 'categories', 'brands'));
    }
    public function searchAdvanced(Request $request)
    {
        $q = Product::query();

        if ($request->name) {
            $q->where('name', 'LIKE', '%' . $request->name . '%');
        }

        if ($request->price) {
            $str = explode("-", $request->price);
            $q->whereBetween('price', [(int)$str[0], (int)$str[1]]);
        }

        if ($request->category) {
            $q->where('id_category', $request->category);
        }

        if ($request->brand) {
            $q->where("id_brand", $request->brand);
        }

        if ($request->status) {
            $q->where("status", 0);
        }

        // $data = $q->get();
        $data = $q->paginate(6);
        foreach ($data as $item) {
            $images = json_decode($item->hinhanh, true);
            $item->image = $images[0];
        }
        return response()->json(['data' => $data]);
    }

    public function searchPrice(Request $request)
    {
        $data = Product::whereBetween('price', [$request->min, $request->max])->get();
        foreach ($data as $item) {
            $images = json_decode($item->hinhanh, true);
            $item->image = $images[0];
        }
        return response()->json(['data' => $data]);
    }
}
