<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\ManageAccountRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageAccountController extends Controller
{
    public function profile()
    {
        $customer = Auth::guard('customer')->user(); // Lấy thông tin người dùng đang đăng nhập
        return view('customer.login.account', compact('customer'));
    }

    // Thực hiện update tài khoản
    public function updateAccount(ManageAccountRequest $request)
    {
        $customer = Auth::guard('customer')->user();

        $customer->update($request->only('name', 'phone', 'address'));

        // Nếu người dùng nhập mật khẩu cũ và mới
        if ($request->filled('current_password') && $request->filled('new_password')) {
            if (!Hash::check($request->current_password, $customer->password)) {
                return back()->with('error', 'Mật khẩu hiện tại không đúng!');
            }

            $customer->update(['password' => Hash::make($request->new_password)]);
        }

        return back()->with('message', 'Cập nhật thông tin thành công!');
    }
}
