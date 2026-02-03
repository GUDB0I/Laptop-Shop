<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OderController extends Controller
{
    public function index(){
        $orders = Order::with('customer')->orderBy('created_at','desc')->get();
        return view('admin.order.index', compact('orders'));
    }
    // Xem chi tiết
    public function show($id)
    {
         $order = Order::with(['customer', 'orderDetails.product'])->findOrFail($id);
        return view('admin.order.show', compact('order'));
    }

    // Xác nhận đơn
    public function confirm(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $status = $request->status;

        // Kiểm tra trạng thái 
        if (!in_array($status, ['Đã xác nhận', 'Đã hủy'])) {
            return redirect()->back()->with('error', 'Trạng thái không hợp lệ');
        }

        $order->update(['status' => $status]);
        return redirect()->route('order.index')->with('message', 'Cập nhật trạng thái đơn hàng thành công');
    }
}
