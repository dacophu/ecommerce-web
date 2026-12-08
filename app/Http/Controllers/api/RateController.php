<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Rate;
use Illuminate\Http\Request;

class RateController extends Controller
{
    public function index()
    {
        $data = Rate::all();
        return response()->json(["data" => $data]);
    }

    public function insert() {}
}
