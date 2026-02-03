@extends('layout.customer')

@section('content')
<div class="container my-5">

    <!-- Thanh tìm kiếm -->
    <h2 class="text-center mb-4 fw-bold">🔍 Kết quả tìm kiếm</h2>

    <form action="{{ route('search') }}" method="GET" class="d-flex justify-content-center mb-5">
        <input type="text" 
               name="keyword" 
               class="form-control me-2 w-50 shadow-sm border-0 rounded-pill px-3" 
               placeholder="Tìm kiếm sản phẩm..." 
               value="{{ request('keyword') }}">
        <button class="btn btn-primary rounded-pill px-4 fw-bold" type="submit">Tìm</button>
    </form>

    @if(!isset($keyword) || trim($keyword) === '')
        <div class="alert alert-info text-center shadow-sm w-75 mx-auto">
            Hãy nhập từ khóa để tìm kiếm.
        </div>
    @else
        <h5 class="mb-4 text-center">
            Kết quả cho: <strong>"{{ $keyword }}"</strong> 
            <span class="text-muted">({{ $products->count() }} sản phẩm)</span>
        </h5>

        @if($products->count() > 0)
            <div class="row g-4">
                @foreach($products as $product)
                    <div class="col-6 col-md-3">
                        <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden hover-shadow transition">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $product->name }}" 
                                     style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                                    <span class="text-muted">No image</span>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column text-center">
                                <h6 class="card-title fw-semibold">{{ $product->name }}</h6>
                                <p class="card-text text-danger fw-bold mb-3">
                                    {{ number_format($product->price ?? 0, 0, ',', '.') }}₫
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
            <div class="alert alert-warning text-center shadow-sm w-75 mx-auto mt-4">
                Không tìm thấy sản phẩm phù hợp.
            </div>
        @endif
    @endif
</div>

<style>
    /* Hiệu ứng hover cho card */
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
</style>
@endsection
