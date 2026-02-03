@extends('layout.admin')
@section('content')
<div class="container mt-5">
    <h2>Danh sách danh mục</h2>
    <a href="{{route('category.create')}}" class="btn btn-primary mb-3">+ Thêm danh mục</a>

    @if (session('message'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 15%;">Tên danh mục</th>
                <th style="width: 55%;">Mô tả</th>
                <th style="width: 15%;">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description }}</td>
                <td>
                    <a href="{{ route('category.edit', ['id' => $category->id]) }}"
                        class="btn btn-warning btn-sm">
                        ✏️ Sửa
                    </a>

                        <a href="{{route('category.destroy',['id'=>$category->id])}}"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                            🗑️ Xóa
                        </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Chưa có danh mục nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @endsection