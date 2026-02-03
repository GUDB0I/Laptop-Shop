@extends('layout.customer')

@section('content')
<style>
    /* --- Trang trí nhẹ nhàng --- */
    .search-bar {
        max-width: 600px;
        margin: 30px auto;
    }

    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: none;
        border-radius: 15px;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }

    .card-title {
        font-size: 1rem;
        font-weight: 600;
        color: #000;
        margin-bottom: 5px;
    }

    .card-text {
        font-size: 0.95rem;
    }

    .btn-primary {
        background-color: #2171B5;
        border: none;
        font-weight: 500;
    }

    .btn-primary:hover {
        background-color: #1a5f98;
    }

    h1 {
        font-size: 1.5rem;
        font-weight: 700;
        border-left: 5px solid #1D8BCD;
        padding-left: 10px;
        color: #1D8BCD;
        margin-top: 40px;
        margin-bottom: 20px;
    }
</style>
<div class="container py-4">

    {{-- Thanh tìm kiếm --}}
    <form action="{{ route('search') }}" method="GET" class="d-flex search-bar">
        <input type="text" 
               name="keyword" 
               class="form-control me-2 shadow-sm" 
               placeholder="🔍 Tìm kiếm sản phẩm..." 
               value="{{ request('keyword') }}">
        <button class="btn btn-primary px-4" type="submit">Tìm</button>
    </form>

    {{-- Thông báo lỗi hoặc cảnh báo --}}
    @if (session('message'))
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Danh mục và sản phẩm --}}
    @foreach($categories as $category)
        <h1>{{ $category->name }}</h1>

        @if($category->product && $category->product->count() > 0)
            <div class="row">
                @foreach($category->product as $product)
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 class="card-img-top" 
                                 alt="{{ $product->name }}" 
                                 style="height: 200px; object-fit: cover; border-top-left-radius: 15px; border-top-right-radius: 15px;">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text text-danger fw-bold mb-3">
                                    {{ number_format($product->price, 0, ',', '.') }}₫
                                </p>
                                <a href="{{ route('product.show',$product->id)}}" class="btn btn-primary w-100">
                                    Xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted ms-3">Chưa có sản phẩm nào trong danh mục này.</p>
        @endif
    @endforeach
</div>
@endsection
