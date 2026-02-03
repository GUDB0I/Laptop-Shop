@extends('layout.customer')
@section('content')
<div class="container my-5">
    <div class="row">
        @if (session('message'))
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        <div class="col-md-5">
            @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded shadow-sm" alt="{{ $product->name }}">
            @else
            <div class="bg-light d-flex align-items-center justify-content-center" style="height:300px;">
                <span class="text-muted">No image</span>
            </div>
            @endif
        </div>

        <div class="col-md-7">
            <h2 class="fw-bold">{{ $product->name }}</h2>
            <p class="text-secondary mb-1">
                <strong>Danh mục:</strong>
                {{ $product->category->name ?? 'Không có danh mục' }}
            </p>
            <h4 class="text-danger fw-bold">{{ number_format($product->price, 0, ',', '.') }}₫</h4>

            <p class="mt-3">{{ $product->description }}</p>

            <div class="mt-4">
                <form action="{{ route('order.store', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">🛒 Đặt hàng ngay</button>
                </form> <br>    
                <a href="{{ route('homecustomer') }}" class="btn btn-outline-secondary">⬅ Quay lại</a>
            </div>
        </div>
    </div>
</div>
@endsection