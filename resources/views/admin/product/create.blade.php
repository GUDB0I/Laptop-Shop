@extends('layout.admin')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">Thêm sản phẩm mới</h2>
    <form action="{{ route('product.store')}}" method="POST" enctype="multipart/form-data" class="border p-4 rounded shadow-sm bg-light" novalidate>
        @csrf
        <!-- Nhập tên sản pham -->
        <div class="mb-3">
            <label for="name" class="form-label fw-bold">Tên sản phẩm</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Nhập tên sản phẩm" required>
            @error('name')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Mô tả -->
        <div class="mb-3">
            <label for="description" class="form-label fw-bold">Mô tả</label>
            <textarea name="description" id="description" rows="4" class="form-control" placeholder="Nhập mô tả sản phẩm" required></textarea>
        </div>

        <!-- Giá -->
        <div class="mb-3">
            <label for="price" class="form-label fw-bold">Giá (VNĐ)</label>
            <input type="number" name="price" id="price" class="form-control" placeholder="Nhập giá sản phẩm" required>
            @error('price')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Danh mục -->
        <div class="mb-3">
            <label for="category_id" class="form-label fw-bold">Danh mục</label>
            <select name="category_id" id="category_id" class="form-select" required>
                <option value="">-- Chọn danh mục --</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Ảnh sản phẩm -->
        <div class="mb-3">
            <label for="image" class="form-label fw-bold">Ảnh sản phẩm</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
        </div>
        <div class="mb-3">
            <label for="stock_quantity" class="form-label fw-bold">Số lượng tồn kho</label>
            <input type="number" name="stock_quantity" id="stock_quantity" class="form-control" placeholder="Nhập số lượng hiện có" required min="0">
            @error('stock_quantity')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Nút submit -->
        <div class="text-center">
            <button type="submit" class="btn btn-primary px-4">Thêm sản phẩm</button>
            <a href="{{ route('product.index') }}" class="btn btn-secondary px-4">Quay lại</a>
        </div>
    </form>
</div>
@endsection