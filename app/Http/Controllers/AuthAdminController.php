<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthAdminController extends Controller
{
    // Trang chủ admin
    public function home(){
        return view('admin.home');
    }

    // Đăng nhập
    public function login(){
        return view('admin.login');
    }
    public function postLogin(LoginRequest $request){
        $credential = $request->only('email','password');
        if(Auth::attempt($credential)){
            return redirect()->intended('home');
        }
        return back()->withErrors([
            'email'=> 'Email hoặc mật khẩu không hợp lệ , vui lòng nhập lại',
        ]);
    }

    //Xử lý logout
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

