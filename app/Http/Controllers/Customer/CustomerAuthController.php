<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerLoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    // Xử lý đăng nhập
    public function login(){
        return view('customer.login.clogin');
    }
    public function postLogin(CustomerLoginRequest $request){
        $credentials = $request->only('email', 'password');

        if (Auth::guard('customer')->attempt($credentials)) {
            return redirect()->route('homecustomer');
        }

        return back()->withErrors(['email' => 'Sai email hoặc mật khẩu!']);
    }
    
    // Xử lý đăng ký
    public function register(){
        return view('customer.login.register');
    }
    public function postRegister(RegisterRequest $request){
        $customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        Auth::guard('customer')->login($customer);
        return redirect()->route('homecustomer')->with('message','Đăng ký thành công');
    }

    // Xử lý đăng xuất
    public function logout(Request $request){
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('customer.login');
    }
}
