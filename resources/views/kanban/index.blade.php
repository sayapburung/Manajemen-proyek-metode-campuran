@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-columns me-2"></i>Kanban Board
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="refreshKanban()">
                <i class="fas fa-sync-alt me-1"></i>Refresh
            </button>
        </div>
    </div>
</div>

<div class="kanban-board">
    <div class="row g-3">
        @foreach($stages as $stage)
        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="kanban-column">
                <div class="kanban-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-uppercase">
                            @if($stage === 'desain')
                                <i class="fas fa-paint-brush me-1"></i>Desain
                            @elseif($stage === 'printing')
                                <i class="fas fa-print me-1"></i>Printing
                            @elseif($stage === 'press')
                                <i class="fas fa-compress me-1"></i>Press
                            @elseif($stage === 'qc')
                                <i class="fas fa-search me-1"></i>QC
                            @elseif($stage === 'pengiriman')
                                <i class="fas fa-shipping-fast me-1"></i>Pengiriman
                            @else
                                <i class="fas fa-check-circle me-1"></i>Selesai
                            @endif
                        </h6>
                        <span class="badge bg-secondary rounded-pill">{{ $kanbanData[$stage]->count() }}</span>
                    </div>
                </div>
                
                <div class="kanban-body" data-stage="{{ $stage }}">
                    @foreach($kanbanData[$stage] as $order)
                    <div class="kanban-card mb-3" data-order-id="{{ $order->id }}">
                        <div class="card">
                            <div class="card-body p-3">
                                <!-- Header -->
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0 fw-bold text-primary">{{ $order->po_number }}</h6>
                                    <span class="badge bg-{{ $order->deadline->isPast() && $order->active == 1 ? 'danger' : 'info' }} small">
                                        {{ $order->deadline->format('d M') }}
                                    </span>
                                </div>
                                
                                <!-- Customer Info -->
                                <div class="mb-2">
                                    <div class="fw-semibold text-dark">{{ $order->nama_konsumen }}</div>
                                    <small class="text-muted">{{ $order->jenis_po }}</small>
                                </div>
                                
                                <!-- Specs -->
                                <div class="row text-center mb-2">
                                    <div class="col-6">
                                        <div class="small fw-bold text-primary">{{ number_format($order->jumlah) }}</div>
                                        <div class="small text-muted">Qty</div>
                                    </div>
                                    <div class="col-6">
                                        <div class="small fw-bold text-primary">{{ $order->meteran }}m</div>
                                        <div class="small text-muted">Length</div>
                                    </div>
                                </div>
                                
                                <!-- Images Preview -->
                                @if($order->images->count() > 0)
                                <div class="mb-2">
                                    <small class="text-muted d-block mb-1">Gambar Desain:</small>
                                    <div class="d-flex gap-1 flex-wrap">
                                        @foreach($order->images->take(4) as $image)
                                        <div class="position-relative">
                                            <img src="{{ Storage::url($image->image_path) }}" 
                                                 class="rounded border kanban-image" 
                                                 style="width: 35px; height: 35px; object-fit: cover; cursor: pointer;" 
                                                 data-bs-toggle="modal" 
                                                 data-bs-target="#imageModal{{ $image->id }}"
                                                 title="{{ $image->original_name }}">
                                        </div>
                                        @endforeach
                                        @if($order->images->count() > 4)
                                            <div class="d-flex align-items-center justify-content-center bg-light border rounded" 
                                                 style="width: 35px; height: 35px;">
                                                <small class="text-muted">+{{ $order->images->count() - 4 }}</small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                
                                <!-- File Download -->
                                @if($order->file)
                                <div class="mb-2">
                                    <a href="{{ Storage::url($order->file) }}" target="_blank" 
                                       class="btn btn-outline-secondary btn-sm w-100">
                                        <i class="fas fa-download me-1"></i>Download File
                                    </a>
                                </div>
                                @endif
                                
                                <!-- Status & Handler -->
                                @php
                                    $currentStage = $order->getCurrentStageStatus();
                                @endphp
                                
                                @if($currentStage)
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">Status:</small>
                                        <span class="badge bg-{{ $currentStage->status === 'completed' ? 'success' : ($currentStage->status === 'in_progress' ? 'warning' : 'secondary') }} small">
                                            {{ ucfirst($currentStage->status) }}
                                        </span>
                                    </div>
                                    
                                    @if($currentStage->handler)
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">Handler:</small>
                                        <small class="fw-semibold">{{ $currentStage->handler->name }}</small>
                                    </div>
                                    @endif
                                </div>
                                @endif
                                
                                <!-- Actions -->
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-outline-primary btn-sm flex-fill" 
                                            onclick="showOrderDetail({{ $order->id }})">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    @if(Auth::user()->canAccessStage($stage))
                                        @if($currentStage && $currentStage->status === 'pending')
                                            <button type="button" class="btn btn-success btn-sm flex-fill" 
                                                    onclick="startStage({{ $order->id }})">
                                                <i class="fas fa-play"></i>
                                            </button>
                                        @elseif($currentStage && $currentStage->status === 'in_progress')
                                            <button type="button" class="btn btn-warning btn-sm flex-fill" 
                                                    onclick="completeStage({{ $order->id }})">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endif
                                    @endif
                                    
                                    @can('access-admin')
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" 
                                                    data-bs-toggle="dropdown">
                                                <i class="fas fa-cog"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                @foreach(['desain', 'printing', 'press', 'qc', 'pengiriman', 'selesai'] as $targetStage)
                                                    @if($targetStage !== $order->current_stage)
                                                    <li>
                                                        <a class="dropdown-item" href="#" 
                                                           onclick="transferStage({{ $order->id }}, '{{ $targetStage }}')">
                                                            Move to {{ ucfirst($targetStage) }}
                                                        </a>
                                                    </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                    @if($kanbanData[$stage]->count() === 0)
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                        <p class="text-muted small mb-0">No orders</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Image Modals -->
@foreach($stages as $stage)
    @foreach($kanbanData[$stage] as $order)
        @foreach($order->images as $image)
        <div class="modal fade" id="imageModal{{ $image->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $image->original_name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="{{ Storage::url($image->image_path) }}" class="img-fluid rounded" alt="{{ $image->original_name }}">
                    </div>
                    <div class="modal-footer">
                        <a href="{{ Storage::url($image->image_path) }}" target="_blank" class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>Download Original
                        </a>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @endforeach
@endforeach

<!-- Complete Stage Modal -->
<div class="modal fade" id="completeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Complete Stage</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="completeForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="completeNotes" class="form-label">Completion Notes (Optional)</label>
                        <textarea class="form-control" id="completeNotes" rows="3" 
                                  placeholder="Add any notes about the completion..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-2"></i>Complete Stage
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentOrderId = null;

function showOrderDetail(orderId) {
    window.open(`/purchase-orders/${orderId}`, '_blank');
}

function startStage(orderId) {
    if (!confirm('Are you sure you want to start this stage?')) return;
    
    fetch(`/kanban/update-stage/${orderId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            action: 'start'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            if (data.reload) {
                setTimeout(() => location.reload(), 1000);
            } else {
                refreshKanban();
            }
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        showAlert('danger', 'An error occurred. Please try again.');
    });
}

function completeStage(orderId) {
    currentOrderId = orderId;
    document.getElementById('completeNotes').value = '';
    new bootstrap.Modal(document.getElementById('completeModal')).show();
}

function transferStage(orderId, toStage) {
    const notes = prompt(`Add notes for transferring to ${toStage}:`);
    if (notes === null) return; // User cancelled
    
    fetch(`/kanban/update-stage/${orderId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            action: 'transfer',
            to_stage: toStage,
            notes: notes
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        showAlert('danger', 'An error occurred. Please try again.');
    });
}

function refreshKanban() {
    location.reload();
}

function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Complete form submission
document.getElementById('completeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!currentOrderId) return;
    
    const notes = document.getElementById('completeNotes').value;
    
    fetch(`/kanban/update-stage/${currentOrderId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            action: 'complete',
            notes: notes
        })
    })
    .then(response => response.json())
    .then(data => {
        bootstrap.Modal.getInstance(document.getElementById('completeModal')).hide();
        
        if (data.success) {
            showAlert('success', data.message);
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        showAlert('danger', 'An error occurred. Please try again.');
    });
});
</script>
@endsection