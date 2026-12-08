<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\frontend\MemberLoginRequest;
use App\Http\Requests\frontend\RegisterMemberRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\UpdateProfileRequest;
use App\Http\Requests\frontend\AddProductRequest;
use App\Http\Requests\frontend\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;
use Exception;

class MemberController extends Controller
{
    public function index()
    {
        $data = User::all();
        return response()->json(['data' => $data]);
    }

    public function signin(MemberLoginRequest $request)
    {
        $login = [
            'email' => $request->email,
            'password' => $request->password,
            'level' => 0
        ];
        $remember = false;
        if ($request->remember_me) {
            $remember = true;
        }

        if (Auth::attempt($login, $remember)) {
            $user = Auth::user();
            $token = $user->createToken('authToken')->plainTextToken;
            return response()->json(['token' => $token, 'Message' => 'Sign in successful'], 200);
        } else {
            return response()->json(['Message' => 'Sign in error'], 400);
        }
    }

    public function signup(RegisterMemberRequest $request)
    {
        $data = $request->all();
        $file = $request->avatar;

        if (!empty($file)) {
            $data['avatar'] = $file->getClientOriginalName();
        }

        $data['password'] == bcrypt($data['password']);
        $data['level'] = 0;
        // dd($data);

        if (User::create($data)) {
            if (!empty($file)) {
                $file->move('upload/user/avatar', $file->getClientOriginalName());
            }
            return response()->json(['Message' => 'Sign up successful'], 200);
        } else {
            return response()->json(['Message' => 'Sign up error'], 400);
        }
    }

    public function update(UpdateProfileRequest $request)
    {
        $user_id = Auth::id();
        $user = User::findOrFail($user_id);

        $data = $request->all();
        $file = $request->avatar;


        if (!empty($file)) {
            $data['avatar'] = $file->getClientOriginalName();
        }

        if ($data['password']) {
            $data['password'] = bcrypt($data['password']);
        } else {
            $data['password'] = $user->password;
        }
        if ($user->update($data)) {
            if (!empty($file)) {
                $file->move('upload/user/avatar', $file->getClientOriginalName());
            }
            return response()->json(['Message' => 'Update successful'], 200);
        } else {
            return response()->json(['Message' => 'Update error'], 400);
        }
    }

    public function getProducts(Request $request)
    {
        try {
            $id = Auth::id();
            $products =  Product::where('id_user', $id)->get();
            return response()->json(['data' => $products], 200);
        } catch (Exception $ex) {
            return response()->json(['Message' => 'Error'], 400);
        }
    }
    private function getProductImages($request)
    {
        $data = [];
        if ($request->file('images')) {
            foreach ($request->file('images') as $xx) {
                $image = Image::read($xx);

                // $name = now() . $xx->getClientOriginalName();
                $name = date('Y-m-d_H-i-s') . $xx->getClientOriginalName();

                $name_2 = "hinh2_" . $name;
                $name_3 = "hinh3_" . $name;

                //$image->move('upload/product/', $name);

                $id_user = Auth::id();

                $folder = public_path('upload/product/' . $id_user);

                if (!File::exists($folder)) {
                    File::makeDirectory($folder, 0777, true);
                }

                $path = $folder . '/' . $name;
                $path2 = $folder . '/' . $name_2;
                $path3 = $folder . '/' . $name_3;

                // $path = public_path('upload/product/' . $id_user . '/' . $name);
                // $path2 = public_path('upload/product/' . $id_user . '/' . $name_2);
                // $path3 = public_path('upload/product/' . $id_user . '/' . $name_3);

                $image->save($path);
                $image->resize(85, 84)->save($path2);
                $image->resize(329, 380)->save($path3);

                $data[] = $name;
            }
            // dd($data);
        }
        return $data;
    }
    public function addProduct(AddProductRequest $request)
    {
        try {
            $data = $this->getProductImages($request);

            $product = new Product();
            $product->id_user  =  Auth::id();
            $product->name  = $request->name;
            $product->price = $request->price;
            $product->id_category =  $request->id_category;
            $product->id_brand = $request->id_brand;
            $product->status = 0;
            $product->sale = $request->sale;
            $product->company = $request->company;
            $product->hinhanh = json_encode($data);
            $product->detail =  $request->detail;
            $product->save();

            return response()->json(['Message' => 'Product has been added successfully'], 200);
        } catch (Exception $ex) {

            return response()->json(['Message' => 'Error'], 400);
        }
    }

    public function updateProduct(UpdateProductRequest $request, $id)
    {
        try {
            $product = Product::where('id', $id)->firstOrFail();
            $hinhxoa = [];
            if ($request->hinhxoa) {
                $hinhxoa = $request->hinhxoa;
            }
            $arr =  json_decode($product->hinhanh, true);
            foreach ($arr as $key => $value) {
                if (in_array($value, $hinhxoa)) {
                    unset($arr[$key]);
                    $id_user = Auth::id();
                    unlink('upload/product/' . $id_user . '/' . $value);
                }
            }
            $arr = array_values($arr);
            if (count($arr) + count($request->images) > 3) {
                return response()->json(['Message' => 'Hình ảnh không được nhiều hơn 3'], 400);
            } else {
                $data = $this->getProductImages($request);
                $data = array_merge($arr, $data);
                //dd($data);
                $product->name  = $request->name;
                $product->price = $request->price;
                $product->id_category =  $request->id_category;
                $product->id_brand = $request->id_brand;
                $product->status = 0;
                $product->sale = $request->sale;
                $product->company = $request->company;
                $product->hinhanh = json_encode($data);
                $product->detail =  $request->detail;
                $product->save();
                return response()->json(['Message' => 'Update product successfully'], 200);
            }
        } catch (Exception $ex) {
            return response()->json(['Message' => 'Error'], 400);
        }
    }

    public function deleteProduct($id)
    {
        try {
            $product = Product::where('id', $id)->firstOrFail();
            $product->hinhanh = json_decode($product->hinhanh, true);
            foreach ($product->hinhanh as $item) {
                $id_user = $product->id_user;
                unlink('upload/product/' . $id_user . '/' . $item);
                unlink('upload/product/' . $id_user . '/' . 'hinh2_' . $item);
                unlink('upload/product/' . $id_user . '/' . 'hinh3_' . $item);
            }
            $product->delete();

            return response()->json(['Message' => 'Delete product successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['Message' => 'Error'], 400);
        }
    }
}
