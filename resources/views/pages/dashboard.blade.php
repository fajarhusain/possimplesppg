@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row g-4 mb-4">

        <style>
        .stat-card {
            border: none;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transition: .3s;
            padding: 24px 18px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
        }

        .stat-icon {
            font-size: 2.6rem;
            color: #00A63E;
            margin-bottom: 10px;
            display: inline-block;
        }

        .stat-title {
            font-weight: 600;
            font-size: 1rem;
            color: #555;
        }

        .stat-value {
            font-weight: 800;
            font-size: 2rem;
            color: #111;
            margin-top: 6px;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            top: -40px;
            right: -40px;
            width: 120px;
            height: 120px;
            background: rgba(0, 166, 62, 0.12);
            border-radius: 50%;
            z-index: 0;
        }

        .stat-card * {
            position: relative;
            z-index: 2;
        }
        </style>

        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-box-seam stat-icon"></i>
                <div class="stat-title">Total Produk</div>
                <div class="stat-value">{{ $totalProducts }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-people stat-icon"></i>
                <div class="stat-title">Total Pelanggan</div>
                <div class="stat-value">{{ $totalCustomers }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-cash-stack stat-icon"></i>
                <div class="stat-title">Pendapatan Hari Ini</div>
                <div class="stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-12">
            <div class="border-0 shadow-sm card">
                <div class="card-body">
                    <h5 class="mb-4 card-title">Penjualan Bulan Ini</h5>
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('addon-style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endpush

@push('addon-script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Revenue',
                data: @json($chartData),
                borderColor: '#00A63E',
                backgroundColor: 'rgba(0,166,62,0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointBackgroundColor: '#00A63E',
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush