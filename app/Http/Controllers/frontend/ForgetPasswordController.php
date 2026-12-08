<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\frontend\SendEmailRequest;
use App\Mail\MailForgetPassword;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ForgetPasswordController extends Controller
{
    public function index()
    {
        return view('frontend/member/forget-password');
    }

    public function sendEmail(SendEmailRequest $request)
    {
        try {
            $user = User::where('email', $request->email)->firstOrFail();

            $data = [
                'subject' => "Forget password mail",
                'body' => "Hello this is test"
            ];
            Mail::to($user->email)->send(new MailForgetPassword($data));
        } catch (Exception $ex) {
            // return redirect()->back()->withErrors('Email không tồn tại');
            dd($ex);
        }
    }
}
