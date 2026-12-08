<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\CreateBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Blog;
use Illuminate\Http\Request;
use App\Models\Rate;
use App\Models\Comment;
use Exception;
use Illuminate\Support\Facades\Auth;


class BlogController extends Controller
{
    public function index()
    {
        $data = Blog::all();
        return response()->json(['data' => $data], 200);
    }

    public function index2($id)
    {
        $blog = Blog::where('id', $id)->firstOrFail();
        return response()->json(['data' => $blog], 200);
    }

    public function insert(CreateBlogRequest $request)
    {
        $file = $request->image;
        Blog::insert([
            "title" => $request->title,
            "image" => $file->getClientOriginalName(),
            "description" => $request->description,
            "content" => $request->content,
            "id_user" => Auth::id(),
            "created_at" => now(),
            "updated_at" => now()
        ]);
        $file->move('upload/blog', $file->getClientOriginalName());
        return response()->json(['Message' => 'Blog was created successfully'], 200);
    }
    public function update(UpdateBlogRequest $request, $id)
    {
        $file = $request->image;
        if (empty($file)) {
            Blog::where('id', $id)->update(["title" => $request->title,  "description" => $request->description, "content" => $request->content]);
        } else {
            Blog::where('id', $id)->update(["title" => $request->title,  "image" => $file->getClientOriginalName(), "description" => $request->description, "content" => $request->content]);
            $file->move('upload/blog', $file->getClientOriginalName());
        }
        return response()->json(['Message' => 'Edit Blog successfully'], 200);
    }

    public function rate(Request $request)
    {
        try {
            Rate::insert(["id_blog" => $request->id_blog, "id_user" => Auth::id(), "rate" => $request->rate]);
            return response()->json(['Message' => 'Rate successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['Message' => 'Error'], 400);
        }
    }

    public function comment(Request $request)
    {
        try {
            $level = 0;
            if ($request->level) {
                $level = $request->level;
            }
            Comment::insert(["id_blog" => $request->id_blog, "id_user" => Auth::id(), "cmt" => $request->cmt, "level" => $level, "created_at" => now(), "updated_at" => now()]);
            $data = Comment::where('id_blog', $request->id_blog)->orderBy('updated_at', 'desc')->firstOrFail();

            return response()->json(['data' => $data]);
        } catch (Exception $ex) {
            return response()->json(['Message' => 'Error'], 400);
        }
    }
}
