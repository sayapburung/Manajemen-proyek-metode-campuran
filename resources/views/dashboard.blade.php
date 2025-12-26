@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Orders</h6>
                        <h3>{{ $totalOrders }}</h3>
                    </div>
                    <i class="fas fa-file-alt fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Active Orders</h6>
                        <h3>{{ $activeOrders }}</h3>
                    </div>
                    <i class="fas fa-clock fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Completed</h6>
                        <h3>{{ $completedOrders }}</h3>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Progress</h6>
                        <h3>{{ $totalOrders > 0 ? round(($completedOrders / $totalOrders) * 100) : 0 }}%</h3>
                    </div>
                    <i class="fas fa-chart-line fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <h4 class="mb-3">Workflow Status Overview</h4>
    </div>
</div>

<div class="row">
    @foreach(['desain', 'printing', 'press', 'qc', 'pengiriman', 'selesai'] as $stage)
    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card stage-card h-100 stage-{{ $stage }}">
            <div class="card-body text-center">
                <div class="mb-2">
                    @if($stage === 'desain')
                        <i class="fas fa-paint-brush fa-2x text-primary"></i>
                    @elseif($stage === 'printing')
                        <i class="fas fa-print fa-2x text-success"></i>
                    @elseif($stage === 'press')
                        <i class="fas fa-compress fa-2x text-warning"></i>
                    @elseif($stage === 'qc')
                        <i class="fas fa-search fa-2x text-danger"></i>
                    @elseif($stage === 'pengiriman')
                        <i class="fas fa-shipping-fast fa-2x text-purple"></i>
                    @else
                        <i class="fas fa-check-circle fa-2x text-teal"></i>
                    @endif
                </div>
                <h6 class="card-title text-capitalize">{{ str_replace('_', ' ', $stage) }}</h6>
                <h3 class="text-primary">{{ $stageCounts[$stage] }}</h3>
                <small class="text-muted">Orders</small>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection