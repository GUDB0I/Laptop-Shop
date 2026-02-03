@extends('layout.customer')

@section('content')
<div class="container mt-4">
    <h2>Chi tiết đơn hàng #{{ $order->id }}</h2>

    <div class="card mt-3 p-3">
        <h5>📦 Thông tin đơn hàng</h5>
        <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Trạng thái:</strong> {{ $order->status }}</p>
        <p><strong>Tổng tiền:</strong> {{ number_format($order->total_amount, 0, ',', '.') }}₫</p>
    </div>

    <div class="card mt-3 p-3">
        <h5>🛍️ Sản phẩm trong đơn hàng</h5>
        <table class="table">
            <thead>
                <tr>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tổng</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderDetails as $detail)
                    <tr>
                        <td>{{ $detail->product->name }}</td>
                        <td>{{ number_format($detail->product->price, 0, ',', '.') }}₫</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>{{ number_format($detail->quantity * $detail->product->price, 0, ',', '.') }}₫</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <a href="{{ route('customer.orders') }}" class="btn btn-secondary mt-3">⬅ Quay lại</a>
</div>
@endsection