@extends('layout.admin')
@section('content')
<div class="container mt-4">
    <h3 class="mb-4">📈 Báo cáo thống kê tổng quan</h3>

    <div class="row text-center mb-5">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5>Hàng tồn kho</h5>
                <h3 class="text-primary">{{ $totalStock }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5>Hàng đã bán</h5>
                <h3 class="text-success">{{ $totalSold }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5>Doanh thu ước tính</h5>
                <h3 class="text-danger">{{ number_format($revenue, 0, ',', '.') }}₫</h3>
            </div>
        </div>
    </div>

    {{-- Biểu đồ cột --}}
    <canvas id="reportChart" height="120"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('reportChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Hàng tồn kho', 'Hàng đã bán', 'Doanh thu (₫)'],
        datasets: [{
            label: 'Thống kê tổng quan',
            data: [{{ $totalStock }}, {{ $totalSold }}, {{ $revenue }}],
            backgroundColor: ['#36A2EB', '#4CAF50', '#FF6384'],
            borderRadius: 8,
        }]
    },
    options: {
        indexAxis: 'y', // biểu đồ cột nằm ngang (đổi thành 'x' nếu muốn dọc)
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Biểu đồ thống kê hàng tồn, hàng bán và doanh thu',
                font: { size: 18 }
            },
            legend: { display: false }
        },
        scales: {
            x: {
                beginAtZero: true,
                ticks: {
                    callback: value => value.toLocaleString() // format đẹp hơn
                }
            }
        }
    }
});
</script>
@endsection