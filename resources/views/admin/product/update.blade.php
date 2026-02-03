@extends('layout.admin')
@section('content')
<form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="mb-3">
        <label>Tên sản phẩm</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}">
        @error('name')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
    <div class="mb-3">
        <label for="description" class="form-label fw-bold">Mô tả</label>
        <textarea name="description" id="description" rows="4" class="form-control" placeholder="{{ old('name', $product->description) }}" required></textarea>
    </div>
    <div class="mb-3">
        <label>Danh mục</label>
        <select name="category_id" class="form-control">
            @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ $product->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Giá</label>
        <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}">
        @error('price')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Số lượng tồn</label>
        <input type="number" name="stock_quantity" class="form-control" value="{{ old('stock_quantity', $product->stock_quantity) }}">
        @error('stock_quantity')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Ảnh hiện tại</label><br>
        @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" width="100">
        @else
        <p>Không có ảnh</p>
        @endif
    </div>

    <div class="mb-3">
        <label>Chọn ảnh mới (nếu muốn thay)</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button type="submit" class="btn btn-success" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?');" >Cập nhật</button>
</form>
@endsection