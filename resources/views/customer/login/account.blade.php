@extends('layout.customer')

@section('content')
<div class="container mt-5">
    <h3>👤 Quản lý tài khoản</h3>

    @if (session('message'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('customer.profile.update') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label>Tên</label>
            <input type="text" name="name" class="form-control" value="{{ $customer->name }}">
            @error('name')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Email (không thể thay đổi)</label>
            <input type="email" class="form-control" value="{{ $customer->email }}" disabled>
        </div>

        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="{{ $customer->phone }}">
            @error('phone')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Địa chỉ</label>
            <input type="text" name="address" class="form-control" value="{{ $customer->address }}">
            @error('address')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <hr>
        <h5>🔒 Đổi mật khẩu (nếu muốn)</h5>
        <div class="mb-3">
            <label>Mật khẩu hiện tại</label>
            <input type="password" name="current_password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Mật khẩu mới</label>
            <input type="password" name="new_password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Nhập lại mật khẩu mới</label>
            <input type="password" name="new_password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật thông tin</button>
    </form>
</div>
@endsection