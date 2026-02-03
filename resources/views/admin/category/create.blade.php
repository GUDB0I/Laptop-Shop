@extends('layout.admin')
@section('content')
<div class="container mt-4">
    <h2>Thêm danh mục mới</h2>

    <form action="{{ route('category.store') }}" method="POST" novalidate>
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Tên danh mục</label>
            <input type="text" name="name" class="form-control" id="name" required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" id="description" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Thêm mới</button>
        <a href="{{ route('category.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection