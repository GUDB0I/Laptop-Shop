@extends('layout.admin')
@section('content')
<div class="container mt-4">
    <h2>Danh sách khách hàng</h2>

    @if (session('message'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <table class="table table-bordered mt-3">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Địa chỉ</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($customers as $customer)
            <tr>
                <td>{{ $customer->id }}</td>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->phone }}</td>
                <td>{{ $customer->address }}</td>
                <td>
                    @if($customer->status === 'active')
                    <span class="badge bg-success">Hoạt động</span>
                    @else
                    <span class="badge bg-secondary">Vô hiệu</span>
                    @endif
                </td>
                <td>
                    <form action="{{ route('customer.toggle', $customer->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit"
                            class="btn btn-sm {{ $customer->status === 'active' ? 'btn-danger' : 'btn-success' }}">
                            {{ $customer->status === 'active' ? 'Vô hiệu hóa' : 'Kích hoạt' }}
                        </button>
                    </form>
                    <a href="{{ route('customer.show', $customer->id) }}" class="btn btn-warning btn-sm">Chi tiết</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Chưa có khách hàng nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection