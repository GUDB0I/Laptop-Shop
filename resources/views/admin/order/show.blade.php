@extends('layout.admin')
@section('content')
<div class="container mt-4">
    <h2>Chi tiết đơn hàng #{{ $order->id }}</h2>

    {{-- Thông tin khách hàng --}}
    <div class="card mt-3 p-3">
        <h5>👤 Thông tin khách hàng</h5>
        <p><strong>Tên:</strong> {{ $order->customer->name ?? 'Không có' }}</p>
        <p><strong>Địa chỉ:</strong> {{ $order->customer->address ?? 'Không có' }}</p>
        <p><strong>Số điện thoại:</strong> {{ $order->customer->phone ?? 'Không có' }}</p>
    </div>

    {{-- Thông tin đơn hàng --}}
    <div class="card mt-3 p-3">
        <h5>📦 Thông tin đơn hàng</h5>
        <p><strong>Tổng tiền:</strong> {{ number_format($order->total_amount, 0, ',', '.') }}₫</p>
        <p><strong>Trạng thái:</strong> {{ $order->status }}</p>
        <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
    </div>

    {{-- Chi tiết đơn hàng --}}
    <div class="card mt-3 p-3">
        <h5>🛒 Sản phẩm trong đơn</h5>

        @if($order->orderDetails->count() > 0)
            <table class="table table-bordered mt-2">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderDetails as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $detail->product->name ?? 'Sản phẩm đã bị xóa' }}</td>
                            <td>{{ number_format($detail->price, 0, ',', '.') }}₫</td>
                            <td>{{ $detail->quantity }}</td>
                            <td>{{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}₫</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Không có sản phẩm trong đơn hàng này.</p>
        @endif
    </div>

    <a href="{{ route('order.index') }}" class="btn btn-secondary mt-3">⬅ Quay lại</a>
</div>
@endsection