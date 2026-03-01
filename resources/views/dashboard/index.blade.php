<style>
    .btn-primary, .bg-primary {
        background-color: #FF69B4 !important;
        border-color: #FF69B4 !important;
        color: #fff !important;
    }
    .btn-primary:hover, .btn-primary:focus, .bg-primary:hover {
        background-color: #B8005C !important;
        border-color: #B8005C !important;
    }
</style>
@extends('layouts.base')

@section('body')
<div class="min-vh-100 bg-light">
    <!-- Sidebar (optional component) -->
    <div class="dashboard-content">
        <!-- Main Content Area -->
        <div class="container-fluid py-4 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 fw-bold">Zephoria Dashboard Overview</h1>
    
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <div class="row g-0">
                            <div class="col-4 bg-primary d-flex align-items-center justify-content-center text-white">
                                <i class="bi bi-bag-check fs-1"></i>
                            </div>
                            <div class="col-8">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="text-muted text-uppercase fs-xs mb-1">Orders</p>
                                            <h3 class="mb-0 fw-bold">{{ $totalOrders }}</h3>
                                        </div>
                                        <a href="{{ route('admin.orders') }}" class="text-primary">
                                            <i class="bi bi-arrow-right-circle fs-4"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <div class="row g-0">
                            <div class="col-4 bg-success d-flex align-items-center justify-content-center text-white">
                                <i class="bi bi-people fs-1"></i>
                            </div>
                            <div class="col-8">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="text-muted text-uppercase fs-xs mb-1">Users</p>
                                            <h3 class="mb-0 fw-bold">{{ $totalUsers }}</h3>
                                        </div>
                                        <a href="{{ route('admin.users') }}" class="text-success">
                                            <i class="bi bi-arrow-right-circle fs-4"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="row g-4">
                <!-- Monthly Sales & Demographics -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="card-title mb-0">Monthly Sales Performance</h5>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary active">Monthly</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary">Quarterly</button>
                                </div>
                            </div>
                            <div style="height: 300px;">
                                {!! $monthChart->container() !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Customer Demographics</h5>
                            <div class="mt-2">
                                {!! $customerChart->container() !!}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Yearly & Range Sales -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Yearly Growth</h5>
                            <div>
                                {!! $yearChart->container() !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Custom Date Range Analysis</h5>
                            <form method="GET" action="{{ route('dashboard.index') }}" class="row g-2 mb-4">
                                <div class="col-md-4">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-white border-end-0">
                                            <i class="bi bi-calendar3"></i>
                                        </span>
                                        <input type="date" name="start_date" class="form-control form-control-sm border-start-0" value="{{ $startDate }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-white border-end-0">
                                            <i class="bi bi-calendar3"></i>
                                        </span>
                                        <input type="date" name="end_date" class="form-control form-control-sm border-start-0" value="{{ $endDate }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-sm btn-primary w-100">Apply Filter</button>
                                </div>
                            </form>
                            <div style="height: 200px;">
                                {!! $rangeChart->container() !!}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Sales Contribution -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="card-title mb-0">Product Sales Distribution</h5>
                                <button class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-filter me-1"></i> Filter
                                </button>
                            </div>
                            <div style="height: 350px;">
                                {!! $pieChart->container() !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Required CSS -->
<style>
    .dashboard-content {
        padding-left: 0;
    }
    
    @media (min-width: 992px) {
        .dashboard-content {
            padding-left: 0;
        }
    }
    
    .fs-xs {
        font-size: 0.75rem;
    }
    
    .card {
        border-radius: 0.75rem;
        transition: transform 0.2s;
    }
    
    .card:hover {
        transform: translateY(-3px);
    }
</style>

<!-- Required Libraries -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Render Chart Scripts -->
{!! $customerChart->script() !!}
{!! $yearChart->script() !!}
{!! $monthChart->script() !!}
{!! $rangeChart->script() !!}
{!! $pieChart->script() !!}
@endsection