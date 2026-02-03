@extends('layout.admin')
@section('content')
<div class="container mt-4">
    <h3>Chi tiết khách hàng: {{ $customer->name }}</h3>

    <ul class="list-group mb-4">
        <li class="list-group-item"><strong>Email:</strong> {{ $customer->email }}</li>
        <li class="list-group-item"><strong>Số điện thoại:</strong> {{ $customer->phone }}</li>
        <li class="list-group-item"><strong>Địa chỉ:</strong> {{ $customer->address }}</li>
        <li class="list-group-item"><strong>Trạng thái:</strong> {{ $customer->status }}</li>
    </ul>

    <h5>Danh sách đơn hàng:</h5>
    @if($customer->orders && $customer->orders->count())
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Mã đơn</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customer->orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ number_format($order->total_amount, 0, ',', '.') }}₫</td>
                <td>{{ $order->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>Khách hàng này chưa có đơn hàng nào.</p>
    @endif

    <a href="{{ route('customer.index') }}" class="btn btn-secondary mt-3">Quay lại</a>
    @endsection