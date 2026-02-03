@extends('layout.admin')
@section('content')
<div class="container mt-4">
    <h2>Danh sách đơn hàng</h2>

    @if (session('message'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Ngày đặt</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->customer->name ?? 'Không có' }}</td>
                <td>{{ number_format($order->total_amount, 0, ',', '.') }}₫</td>
                <td>{{ $order->status }}</td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <a href="{{ route('order.show', $order->id) }}" class="btn btn-info btn-sm">👁 Xem</a>
                    <form action="{{ route('order.confirm', $order->id) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="status" value="Đã xác nhận">
                        <button class="btn btn-success btn-sm" onclick="return confirm('Xác nhận đơn hàng này?')">✔ Xác nhận đơn hàng</button>
                    </form>
                    <form action="{{ route('order.confirm', $order->id) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="status" value="Đã hủy">
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hủy đơn hàng này?')">✖ Hủy đơn hàng</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">Chưa có đơn hàng nào</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection