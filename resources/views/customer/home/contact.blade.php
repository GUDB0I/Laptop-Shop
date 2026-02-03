@extends('layout.customer')
@section('content')
<div class="container my-5">
    <div class="row">
        <!-- Ảnh cửa hàng -->
        <div class="col-md-6 mb-4">
            <img src="https://img.freepik.com/premium-photo/laptops-sale-counter-computer-store_1127-42947.jpg" 
                 alt="Ảnh cửa hàng" class="img-fluid rounded shadow">
        </div>

        <!-- Thông tin cửa hàng -->
        <div class="col-md-6">
            <h2 class="mb-3 text-primary fw-bold">Liên hệ với chúng tôi</h2>
            <p>
                Chào mừng bạn đến với <strong>BKT Store</strong> – nơi cung cấp các sản phẩm công nghệ chính hãng,
                chất lượng hàng đầu và dịch vụ tận tâm. Hãy liên hệ với chúng tôi nếu bạn cần hỗ trợ hoặc muốn biết thêm thông tin!
            </p>

            <ul class="list-unstyled mt-4">
                <li><i class="bi bi-geo-alt-fill text-primary me-2"></i><strong>Địa chỉ:</strong> 123 Đường XXX, ,Quận XXX ,TP Hà Nội</li>
                <li><i class="bi bi-telephone-fill text-primary me-2"></i><strong>Số điện thoại:</strong> 09013213123</li>
                <li><i class="bi bi-envelope-fill text-primary me-2"></i><strong>Email:</strong> contact@bktstore.vn</li>
            </ul>

            <h5 class="mt-4 mb-2 fw-bold text-secondary">Kết nối với chúng tôi</h5>
            <div class="d-flex gap-3">
                <a href="https://facebook.com" target="_blank" class="text-decoration-none text-primary fs-4"><i class="bi bi-facebook"></i></a>
                <a href="https://instagram.com" target="_blank" class="text-decoration-none text-danger fs-4"><i class="bi bi-instagram"></i></a>
                <a href="https://x.com" target="_blank" class="text-decoration-none text-dark fs-4"><i class="bi bi-twitter-x"></i></a>
            </div>
        </div>
    </div>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
@endsection