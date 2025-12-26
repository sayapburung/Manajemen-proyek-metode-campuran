@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Detail Purchase Order</h1>
    <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- PO Details -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $purchaseOrder->po_number }}</h5>
                <span class="badge bg-{{ $purchaseOrder->active == 1 ? 'warning' : 'success' }} fs-6">
                    {{ $purchaseOrder->active == 1 ? 'In Progress' : 'Completed' }}
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Konsumen:</strong></td>
                                <td>{{ $purchaseOrder->nama_konsumen }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jenis PO:</strong></td>
                                <td>{{ $purchaseOrder->jenis_po }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jumlah:</strong></td>
                                <td>{{ number_format($purchaseOrder->jumlah) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Meteran:</strong></td>
                                <td>{{ $purchaseOrder->meteran }} m</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Tanggal Order:</strong></td>
                                <td>{{ $purchaseOrder->tanggal_order->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Deadline:</strong></td>
                                <td class="{{ $purchaseOrder->deadline->isPast() && $purchaseOrder->active == 1 ? 'text-danger' : '' }}">
                                    {{ $purchaseOrder->deadline->format('d M Y') }}
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Dibuat oleh:</strong></td>
                                <td>{{ $purchaseOrder->creator->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Current Stage:</strong></td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ ucfirst(str_replace('_', ' ', $purchaseOrder->current_stage)) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($purchaseOrder->file)
                <div class="mt-3">
                    <strong>File:</strong>
                    <a href="{{ Storage::url($purchaseOrder->file) }}" target="_blank" class="btn btn-sm btn-outline-primary ms-2">
                        <i class="fas fa-download me-1"></i>Download
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Images -->
        @if($purchaseOrder->images->count() > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Gambar Desain</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($purchaseOrder->images as $image)
                    <div class="col-md-3 mb-3">
                        <div class="card">
                            <img src="{{ Storage::url($image->image_path) }}" class="card-img-top" style="height: 150px; object-fit: cover;" alt="Design Image">
                            <div class="card-body p-2">
                                <small class="text-muted">{{ $image->original_name }}</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Workflow Progress -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Workflow Progress</h6>
            </div>
            <div class="card-body">
                @php
                    $stages = ['desain', 'printing', 'press', 'qc', 'pengiriman', 'selesai'];
                    $stageIcons = [
                        'desain' => 'fas fa-paint-brush',
                        'printing' => 'fas fa-print',
                        'press' => 'fas fa-compress',
                        'qc' => 'fas fa-search',
                        'pengiriman' => 'fas fa-shipping-fast',
                        'selesai' => 'fas fa-check-circle'
                    ];
                @endphp

                <div class="timeline">
                    @foreach($stages as $index => $stage)
                        @php
                            $stageData = $purchaseOrder->workflowStages->firstWhere('stage_name', $stage);
                            $isCurrent = $purchaseOrder->current_stage === $stage;
                            $isCompleted = $stageData && $stageData->status === 'completed';
                            $isInProgress = $stageData && $stageData->status === 'in_progress';
                        @endphp
                        
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <div class="rounded-circle d-flex align-items-center justify-content-center 
                                    {{ $isCompleted ? 'bg-success text-white' : ($isCurrent ? 'bg-primary text-white' : 'bg-light text-muted') }}" 
                                    style="width: 40px; height: 40px;">
                                    <i class="{{ $stageIcons[$stage] }}"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">{{ ucfirst(str_replace('_', ' ', $stage)) }}</h6>
                                @if($stageData)
                                    <small class="text-muted">
                                        Status: 
                                        <span class="badge bg-{{ $stageData->status === 'completed' ? 'success' : ($stageData->status === 'in_progress' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($stageData->status) }}
                                        </span>
                                        
                                        @if($stageData->handler)
                                            | Handler: {{ $stageData->handler->name }}
                                        @endif
                                        
                                        @if($stageData->started_at)
                                            | Started: {{ $stageData->started_at->format('d M Y H:i') }}
                                        @endif
                                        
                                        @if($stageData->completed_at)
                                            | Completed: {{ $stageData->completed_at->format('d M Y H:i') }}
                                        @endif
                                    </small>
                                    
                                    @if($stageData->notes)
                                        <div class="mt-1">
                                            <small class="text-info">Notes: {{ $stageData->notes }}</small>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                        
                        @if($index < count($stages) - 1)
                            <div class="ms-2 mb-2" style="height: 20px; width: 2px; background-color: #dee2e6;"></div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Stage Actions -->
        @if($purchaseOrder->active == 1)
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Stage Actions</h6>
            </div>
            <div class="card-body">
                @php
                    $currentStageData = $purchaseOrder->getCurrentStageStatus();
                    $canAccessStage = Auth::user()->canAccessStage($purchaseOrder->current_stage);
                @endphp

                @if($canAccessStage)
                    <form action="{{ route('purchase-orders.update-stage', $purchaseOrder) }}" method="POST">
                        @csrf
                        
                        @if($currentStageData && $currentStageData->status === 'pending')
                            <button type="submit" name="action" value="start" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-play me-2"></i>Start {{ ucfirst($purchaseOrder->current_stage) }}
                            </button>
                        @endif

                        @if($currentStageData && $currentStageData->status === 'in_progress')
                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes (Optional)</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                            </div>
                            <button type="submit" name="action" value="complete" class="btn btn-success w-100 mb-2">
                                <i class="fas fa-check me-2"></i>Complete {{ ucfirst($purchaseOrder->current_stage) }}
                            </button>
                        @endif
                    </form>
                @endif

                @can('access-admin')
                    <hr>
                    <form action="{{ route('purchase-orders.update-stage', $purchaseOrder) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="to_stage" class="form-label">Transfer to Stage</label>
                            <select class="form-select" id="to_stage" name="to_stage" required>
                                <option value="">Select Stage</option>
                                @foreach(['desain', 'printing', 'press', 'qc', 'pengiriman', 'selesai'] as $stage)
                                    @if($stage !== $purchaseOrder->current_stage)
                                        <option value="{{ $stage }}">{{ ucfirst($stage) }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="transfer_notes" class="form-label">Transfer Notes</label>
                            <textarea class="form-control" id="transfer_notes" name="notes" rows="2"></textarea>
                        </div>
                        <button type="submit" name="action" value="transfer" class="btn btn-warning w-100">
                            <i class="fas fa-exchange-alt me-2"></i>Transfer Stage
                        </button>
                    </form>
                @endcan
            </div>
        </div>
        @endif

        <!-- Stage Transitions History -->
        @if($purchaseOrder->stageTransitions->count() > 0)
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Transition History</h6>
            </div>
            <div class="card-body">
                @foreach($purchaseOrder->stageTransitions as $transition)
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <small class="text-muted d-block">{{ $transition->created_at->format('d M Y H:i') }}</small>
                        <strong>
                            @if($transition->from_stage)
                                {{ ucfirst($transition->from_stage) }} → 
                            @endif
                            {{ ucfirst($transition->to_stage) }}
                        </strong>
                        <small class="text-muted d-block">by {{ $transition->transitioner->name }}</small>
                        @if($transition->notes)
                            <small class="text-info d-block">{{ $transition->notes }}</small>
                        @endif
                    </div>
                </div>
                @if(!$loop->last)<hr class="my-2">@endif
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection