@extends('layout.admin')
@section('content')
<style>
  .menu-icon {
    text-align: center;
    padding: 25px;
    border: 1px solid #ddd;
    border-radius: 10px;
    background-color: white;
    transition: transform 0.2s, box-shadow 0.2s;
  }

  .menu-icon:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  }

  .menu-icon i {
    font-size: 40px;
    margin-bottom: 10px;
    color: #1D8BCD;
  }

  .rules-box {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 20px;
  }

  .rules-box h5 {
    font-weight: bold;
    color: #1D8BCD;
    margin-bottom: 15px;
  }

  .contact-info {
    margin-top: 15px;
    font-size: 14px;
  }
</style>

<div class="row g-4">

  <!-- Menu bên trái -->
  <div class="col-md-8">
    <div class="row row-cols-2 row-cols-md-3 g-4">

      <div class="col">
        <a href="{{ route('product.index') }}" class="menu-icon text-decoration-none text-dark d-block">
          <i class="bi bi-phone fs-1 text-primary"></i>
          <div class="fw-semibold">Quản lý sản phẩm</div>
        </a>
      </div>

      <div class="col">
        <a href="{{ route('category.index') }}" class="menu-icon text-decoration-none text-dark d-block">
          <i class="bi bi-tags fs-1 text-primary"></i>
          <div class="fw-semibold">Quản lý danh mục</div>
        </a>
      </div>

      <div class="col">
        <a href="{{ route('order.index') }}" class="menu-icon text-decoration-none text-dark d-block">
          <i class="bi bi-bag-check fs-1 text-primary"></i>
          <div class="fw-semibold">Quản lý đơn hàng</div>
        </a>
      </div>

      <div class="col">
        <a href="{{ route('customer.index') }}" class="menu-icon text-decoration-none text-dark d-block">
          <i class="bi bi-people fs-1 text-primary"></i>
          <div class="fw-semibold">Quản lý khách hàng</div>
        </a>
      </div>
      <div class="col">
        <a href="{{ route('report.index') }}" class="menu-icon text-decoration-none text-dark d-block">
          <i class="bi bi-graph-up fs-1 text-primary"></i>
          <div class="fw-semibold">Báo cáo thống kê</div>
        </a>
      </div>
    </div>
  </div>

  <!-- Quy tắc nhân viên -->
  <div class="col-md-4">
    <div class="rules-box">
      <h5>Bảng quy tắc nhân viên</h5>
      <p><strong>Quy tắc 1:</strong> Thời gian xử lý đơn hàng: Mọi đơn hàng phải được xác nhận và chuyển trạng thái trong vòng tối đa 2 giờ làm việc (Không bao gồm giờ nghỉ).</p>
      <p><strong>Quy tắc 2:</strong> Tồn kho: Luôn kiểm tra tồn kho vật lý và hệ thống trước khi xác nhận đơn hàng trị giá trên 50 triệu VND.</p>
      <p><strong>Quy tắc 3:</strong> Bàn giao ca: Ghi lại tối thiểu 3 việc cần theo dõi vào sổ/hệ thống trước khi kết thúc ca làm việc.</p>

      <h6 class="mt-4 fw-bold text-primary">Liên hệ khẩn cấp</h6>
      <div class="contact-info">
        <p><strong>Quản lý Kho:</strong> Ông/Bà A (09xx.xxx.xxx)</p>
        <p><strong>Phòng Kế toán:</strong> Bà B (Email: ketoan@laptopshop.vn)</p>
        <p><strong>Hỗ trợ Kỹ thuật:</strong> Số nội bộ 103</p>
      </div>
    </div>
  </div>

</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

@endsection