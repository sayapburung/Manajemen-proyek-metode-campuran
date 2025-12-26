@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Purchase Orders</h1>
    @can('create', App\Models\PurchaseOrder::class)
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('purchase-orders.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah PO
        </a>
    </div>
    @endcan
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>PO Number</th>
                <th>Konsumen</th>
                <th>Jenis PO</th>
                <th>Jumlah</th>
                <th>Meteran</th>
                <th>Stage</th>
                <th>Status</th>
                <th>Deadline</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($purchaseOrders as $po)
            <tr>
                <td>
                    <strong>{{ $po->po_number }}</strong>
                </td>
                <td>{{ $po->nama_konsumen }}</td>
                <td>{{ $po->jenis_po }}</td>
                <td>{{ number_format($po->jumlah) }}</td>
                <td>{{ $po->meteran }} m</td>
                <td>
                    <span class="badge bg-{{ $po->current_stage === 'selesai' ? 'success' : 'primary' }}">
                        {{ ucfirst(str_replace('_', ' ', $po->current_stage)) }}
                    </span>
                </td>
                <td>
                    @if($po->active == 1)
                        <span class="badge bg-warning">In Progress</span>
                    @else
                        <span class="badge bg-success">Completed</span>
                    @endif
                </td>
                <td>
                    <span class="{{ $po->deadline->isPast() && $po->active == 1 ? 'text-danger' : '' }}">
                        {{ $po->deadline->format('d M Y') }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('purchase-orders.show', $po) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye"></i>
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada purchase order</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $purchaseOrders->links() }}
@endsection