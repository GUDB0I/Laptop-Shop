@extends('layout.admin')
@section('content')
<div class="container mt-4">
    <h2>Danh sách sản phẩm</h2>
    <a href="{{route('product.create')}}" class="btn btn-primary mb-3">+ Thêm sản phẩm</a>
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
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Kho</th>
                <th>Ảnh</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name }}</td>
                <td>{{ number_format($product->price, 0, ',', '.') }}₫</td>
                <td>{{ $product->stock_quantity }}</td>
                <td>
                    @if($product->image)
                    <img width="150" src="{{ asset('storage/'.$product->image) }}" alt="not found">
                    @else
                    <span>Không có</span>
                    @endif
                </td>
                <td>
                    <a href="{{route('product.edit',$product->id)}}"
                        class="btn btn-warning btn-sm">
                        ✏️ Sửa
                    </a>
                    <form action="" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <a href="{{ route('product.destroy',$product->id)}}"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                            🗑️ Xóa
                        </a>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Chưa có sản phẩm nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @endsection