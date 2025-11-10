@extends('layouts.admin')
<head>
    <link rel="stylesheet" href="{{ asset('css/adminReport.css') }}">
</head>
@section('title', 'Báo cáo')

@section('content')
<div class="section-container report">
    <h2 class="section-title">Báo cáo</h2>

    <!-- Controls: filter + export -->
    <div class="report-controls">
        <!-- Nút filter -->
        <div class="report-filters">
            <button data-type="category" class="active">Danh mục</button>
            <button data-type="day">Ngày</button>
            <button data-type="month">Tháng</button>
            <button data-type="year">Năm</button>
        </div>

        <!-- Nút xuất báo cáo -->
        <div class="report-export">
            <button id="exportPdf">Xuất PDF</button>
        </div>
    </div>

    <div style="width:100%; max-width:1128px; height:512px;">
        <canvas id="reportChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const categoryRevenue = @json($categoryRevenue);
const revenueByDate = @json($revenueByDate);
const revenueByMonth = @json($revenueByMonth);
const revenueByYear = @json($revenueByYear);
const categoriesMap = @json($categoriesMap);

let chartType = 'category';
const ctx = document.getElementById('reportChart').getContext('2d');
let reportChart;

function formatCurrency(value) {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
}

function renderChart(type) {
    let labels = [];
    let data = [];

    switch(type) {
        case 'category':
            labels = categoryRevenue.map(r => categoriesMap[r.category_id] ?? `#${r.category_id}`);
            data = categoryRevenue.map(r => parseFloat(r.total_revenue));
            break;
        case 'day':
            labels = revenueByDate.map(r => new Date(r.date).toLocaleDateString('vi-VN'));
            data = revenueByDate.map(r => parseFloat(r.total_revenue));
            break;
        case 'month':
            labels = revenueByMonth.map(r => r.month);
            data = revenueByMonth.map(r => parseFloat(r.total_revenue));
            break;
        case 'year':
            labels = revenueByYear.map(r => r.year);
            data = revenueByYear.map(r => parseFloat(r.total_revenue));
            break;
    }

    if(reportChart) reportChart.destroy();

    reportChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Tổng doanh thu',
                data: data,
                borderColor: '#4CAF50',
                backgroundColor: 'rgba(76, 175, 80, 0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    ticks: {
                        callback: function(value) { return formatCurrency(value); }
                    }
                }
            }
        }
    });
}

document.querySelectorAll('.report-filters button').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.report-filters button').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        chartType = this.dataset.type;
        renderChart(chartType);
    });
});

// render ban đầu
renderChart(chartType);

//XUẤT BÁO CÁO THEO TỪNG LOẠI
// document.getElementById('exportPdf').addEventListener('click', () => {
//     window.location.href = `/admin/reports/export?type=${chartType}`;
// });
document.getElementById('exportPdf').addEventListener('click', () => {
    window.location.href = `/admin/reports/export?type=all`;
});
</script>
@endsection
