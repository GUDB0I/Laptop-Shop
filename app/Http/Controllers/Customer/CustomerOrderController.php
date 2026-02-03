<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{
    public function store(Request $request, $id)
    {
        // tạo đơn hàng mới
        $customer = Auth::guard('customer')->user();
        $product = Product::findOrFail($id);

        $order = Order::create([
            'customer_id' => $customer->id,
            'total_amount' => $product->price,
        ]);
        // Thêm chi tiết đơn hàng
        OrderDetail::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1, // mặc định 1 sản phẩm
            'price' => $product->price
        ]);
        return redirect()->route('customer.orders')->with('message', 'Đặt hàng thành công!');
    }
    // Danh sách đơn hàng
    public function index()
    {
        $customer = Auth::guard('customer')->user();
        $orders = $customer->orders()->with('orderDetails.product')->latest()->get();

        return view('customer.order.index', compact('orders'));
    }

    // Hủy đơn hàng
    public function destroy($id)
    {
        $customer = Auth::guard('customer')->user();

        $order = Order::where('id', $id)
            ->where('customer_id', $customer->id)
            ->firstOrFail();

        $order->delete();

        return redirect()->route('customer.orders')->with('message', 'Đã hủy đơn hàng thành công!');
    }

    public function show($id)
    {
        $customer = Auth::guard('customer')->user();

        // Đảm bảo chỉ xem đơn của chính họ
        $order = Order::where('id', $id)
            ->where('customer_id', $customer->id)
            ->with('orderDetails.product')
            ->firstOrFail();

        return view('customer.order.detail', compact('order'));
    }
}
