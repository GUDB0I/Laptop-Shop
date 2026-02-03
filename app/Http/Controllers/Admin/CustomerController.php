<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(){
        $customers = Customer::orderBy('id','desc')->get();
        return view('admin.customer.index',compact('customers'));
    }
   public function toggleStatus($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->status = $customer->status === 'active' ? 'inactive' : 'active';
        $customer->save();

        return redirect()->route('customer.index')->with('message', 'Cập nhật trạng thái khách hàng thành công!');
    }

    public function show($id)
    {
        $customer = Customer::with('orders')->findOrFail($id);
        return view('admin.customer.show', compact('customer'));
    }
}
