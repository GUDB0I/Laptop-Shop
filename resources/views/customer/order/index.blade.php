@extends('layout.customer')

@section('content')
<div class="container mt-4">
    <h2>🛒 Đơn hàng của tôi</h2>
    @if (session('message'))
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($orders->count() > 0)
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ number_format($order->total_amount, 0, ',', '.') }}₫</td>
                <td>{{ $order->status }}</td>
                <td>
                    <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-primary btn-sm">
                        Xem chi tiết
                    </a>
                    <a href="{{ route('destroy', $order->id) }}" class="btn btn-danger btn-sm"
                    onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?');">
                        Hủy đơn
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>Bạn chưa có đơn hàng nào.</p>
    @endif
</div>
@endsection