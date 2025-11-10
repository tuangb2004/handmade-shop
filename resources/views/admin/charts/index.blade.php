@extends ('layouts.admin')
<head>
    <link rel="stylesheet" href="{{ asset('css/adminChart.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

@section('content')
<div class="section-container chart">
    <h2 class="section-title">Biểu đồ</h2>
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header">Doanh thu theo danh mục</div>
                <div class="card-body chart-wrap"><canvas id="categoryRevenueChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header">Doanh thu theo ngày (30 ngày)</div>
                <div class="card-body chart-wrap"><canvas id="revenueByDateChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header">Doanh thu theo tháng (12 tháng)</div>
                <div class="card-body chart-wrap"><canvas id="revenueByMonthChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header">Doanh thu theo năm</div>
                <div class="card-body chart-wrap"><canvas id="revenueByYearChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header">Doanh thu theo phương thức thanh toán</div>
                <div class="card-body chart-wrap"><canvas id="revenueByPaymentMethodChart"></canvas></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
window.addEventListener('DOMContentLoaded', () => {
    const catLabels = @json($catLabels ?? []);
    const catRevenue = (@json($catRevenue ?? [])).map(Number);

    const revDateLabels = @json($revDateLabels ?? []);
    const revDateData = (@json($revDateData ?? [])).map(Number);

    const revMonthLabels = @json($revMonthLabels ?? []);
    const revMonthData = (@json($revMonthData ?? [])).map(Number);

    const revYearLabels = @json($revYearLabels ?? []);
    const revYearData = (@json($revYearData ?? [])).map(Number);

    const payLabels = @json($paymentMethodLabels ?? []);
    const payRevenue = (@json($paymentMethodRevenue ?? [])).map(Number);

    // Màu sắc ngẫu nhiên hoặc theo danh sách cho nhiều item
    const chartColors = [
        '#4CAF50', '#FF9800', '#2196F3', '#9C27B0', '#FF5722', '#00BCD4', '#E91E63'
    ];

    const mk = (el, type, labels, data, label, opts = {}) => {
        let backgroundColor = chartColors;
        let borderColor = chartColors;

        // Nếu line chart, chỉ dùng màu xanh nhạt
        if(type === 'line') {
            backgroundColor = 'rgba(76, 175, 80, 0.2)';
            borderColor = '#4CAF50';
        } else if(type === 'bar' && labels.length === 1) {
            // Nếu bar 1 dataset, dùng màu xanh
            backgroundColor = 'rgba(76, 175, 80, 0.2)';
            borderColor = '#4CAF50';
        }

        return new Chart(el, {
            type,
            data: {
                labels,
                datasets: [{
                    label,
                    data,
                    borderWidth: 2,
                    borderColor: Array.isArray(borderColor) ? borderColor.slice(0, data.length) : borderColor,
                    backgroundColor: Array.isArray(backgroundColor) ? backgroundColor.slice(0, data.length) : backgroundColor,
                    fill: type === 'line'
                }]
            },
            options: Object.assign({
                responsive: true,
                maintainAspectRatio: false,
                scales: (type === 'pie' ? {} : { y: { beginAtZero: true } })
            }, opts)
        });
    };

    // Biểu đồ danh mục (mỗi cột 1 màu)
    mk(document.getElementById('categoryRevenueChart'), 'bar', catLabels, catRevenue, 'Doanh thu (VNĐ)');

    // Line chart vẫn full xanh
    mk(document.getElementById('revenueByDateChart'), 'line', revDateLabels, revDateData, 'Doanh thu (VNĐ)', {
        elements: { line: { tension: 0.3 } }
    });

    mk(document.getElementById('revenueByMonthChart'), 'bar', revMonthLabels, revMonthData, 'Doanh thu (VNĐ)');
    mk(document.getElementById('revenueByYearChart'), 'bar', revYearLabels, revYearData, 'Doanh thu (VNĐ)');

    // Pie chart phương thức thanh toán (mỗi phần 1 màu)
    new Chart(document.getElementById('revenueByPaymentMethodChart'), {
        type: 'pie',
        data: {
            labels: payLabels,
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: payRevenue,
                borderColor: chartColors.slice(0, payRevenue.length),
                backgroundColor: chartColors.slice(0, payRevenue.length)
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
});
</script>

@endsection
