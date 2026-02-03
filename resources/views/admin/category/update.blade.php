@extends('layout.admin')
@section('content')
<form action="{{ route('category.update', $category->id) }}" method="POST" novalidate>
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Tên danh mục</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
        @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Mô tả</label>
        <textarea name="description" class="form-control">{{ old('description', $category->description) }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">Cập nhật</button>
    <a href="{{ route('category.index') }}" class="btn btn-secondary">Quay lại</a>
</form>
@endsection