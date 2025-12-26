<?php
// resources/views/workflow/stage.blade.php
?>
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        @if($stage === 'desain')
            <i class="fas fa-paint-brush me-2"></i>Desain/Layout
        @elseif($stage === 'printing')
            <i class="fas fa-print me-2"></i>Printing
        @elseif($stage === 'press')
            <i class="fas fa-compress me-2"></i>Press
        @elseif($stage === 'qc')
            <i class="fas fa-search me-2"></i>Quality Control
        @elseif($stage === 'pengiriman')
            <i class="fas fa-shipping-fast me-2"></i>Pengiriman
        @endif
        Stage
    </h1>
    <div class="badge bg-primary fs-6">
        {{ $orders->total() }} Orders
    </div>
</div>

@if($orders->count() > 0)
<div class="row">
    @foreach($orders as $order)
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card workflow-card stage-{{ $stage }} h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="card-title mb-0">{{ $order->po_number }}</h6>
                    <span class="badge bg-{{ $order->deadline->isPast() ? 'danger' : 'info' }}">
                        {{ $order->deadline->format('d M') }}
                    </span>
                </div>
                
                <div class="mb-3">
                    <strong class="text-primary">{{ $order->nama_konsumen }}</strong>
                    <div class="text-muted small">{{ $order->jenis_po }}</div>
                </div>
                
                <div class="row text-center mb-3">
                    <div class="col">
                        <div class="fw-bold">{{ number_format($order->jumlah) }}</div>
                        <small class="text-muted">Qty</small>
                    </div>
                    <div class="col">
                        <div class="fw-bold">{{ $order->meteran }}m</div>
                        <small class="text-muted">Length</small>
                    </div>
                </div>
                
                @php
                    $currentStage = $order->getCurrentStageStatus();
                @endphp
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <small class="text-muted">Status:</small>
                        <span class="badge bg-{{ $currentStage && $currentStage->status === 'completed' ? 'success' : ($currentStage && $currentStage->status === 'in_progress' ? 'warning' : 'secondary') }}">
                            {{ $currentStage ? ucfirst($currentStage->status) : 'Pending' }}
                        </span>
                    </div>
                    
                    @if($currentStage && $currentStage->handler)
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="text-muted">Handler:</small>
                            <small>{{ $currentStage->handler->name }}</small>
                        </div>
                    @endif
                    
                    @if($currentStage && $currentStage->started_at)
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Started:</small>
                            <small>{{ $currentStage->started_at->format('d M H:i') }}</small>
                        </div>
                    @endif
                </div>
                
                <div class="d-flex gap-2">
                    <a href="{{ route('purchase-orders.show', $order) }}" class="btn btn-outline-primary btn-sm flex-fill">
                        <i class="fas fa-eye me-1"></i>Detail
                    </a>
                    
                    @if(Auth::user()->canAccessStage($stage))
                        @if($currentStage && $currentStage->status === 'pending')
                            <form action="{{ route('purchase-orders.update-stage', $order) }}" method="POST" class="flex-fill">
                                @csrf
                                <button type="submit" name="action" value="start" class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-play me-1"></i>Start
                                </button>
                            </form>
                        @elseif($currentStage && $currentStage->status === 'in_progress')
                            <button type="button" class="btn btn-success btn-sm flex-fill" 
                                    data-bs-toggle="modal" data-bs-target="#completeModal{{ $order->id }}">
                                <i class="fas fa-check me-1"></i>Complete
                            </button>
                        @endif
                    @endif
                </div>
                
                @if($order->images->count() > 0)
                <div class="mt-3">
                    <small class="text-muted">Images:</small>
                    <div class="d-flex gap-1 mt-1">
                        @foreach($order->images->take(3) as $image)
                        <img src="{{ Storage::url($image->image_path) }}" class="rounded" 
                             style="width: 30px; height: 30px; object-fit: cover;" 
                             data-bs-toggle="modal" data-bs-target="#imageModal{{ $image->id }}">
                        @endforeach
                        @if($order->images->count() > 3)
                            <div class="d-flex align-items-center justify-content-center bg-light rounded" 
                                 style="width: 30px; height: 30px;">
                                <small>+{{ $order->images->count() - 3 }}</small>
                            </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Complete Modal -->
    @if(Auth::user()->canAccessStage($stage) && $currentStage && $currentStage->status === 'in_progress')
    <div class="modal fade" id="completeModal{{ $order->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Complete {{ ucfirst($stage) }} - {{ $order->po_number }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('purchase-orders.update-stage', $order) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="notes{{ $order->id }}" class="form-label">Completion Notes (Optional)</label>
                            <textarea class="form-control" id="notes{{ $order->id }}" name="notes" rows="3" 
                                      placeholder="Add any notes about the completion..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="action" value="complete" class="btn btn-success">
                            <i class="fas fa-check me-2"></i>Complete Stage
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Image Modals -->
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
            </div>
        </div>
    </div>
    @endforeach
    @endforeach
</div>

<div class="d-flex justify-content-center">
    {{ $orders->links() }}
</div>

@else
<div class="text-center py-5">
    <div class="mb-4">
        @if($stage === 'desain')
            <i class="fas fa-paint-brush fa-4x text-muted"></i>
        @elseif($stage === 'printing')
            <i class="fas fa-print fa-4x text-muted"></i>
        @elseif($stage === 'press')
            <i class="fas fa-compress fa-4x text-muted"></i>
        @elseif($stage === 'qc')
            <i class="fas fa-search fa-4x text-muted"></i>
        @elseif($stage === 'pengiriman')
            <i class="fas fa-shipping-fast fa-4x text-muted"></i>
        @endif
    </div>
    <h4 class="text-muted">No Orders in {{ ucfirst($stage) }} Stage</h4>
    <p class="text-muted">All orders in this stage have been processed or there are no orders yet.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">
        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
    </a>
</div>
@endif
@endsection

<?php
// database/seeders/DatabaseSeeder.php
?>
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create users with different roles
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Design Staff',
            'email' => 'desain@example.com',
            'password' => Hash::make('password'),
            'role' => 'desain',
        ]);

        User::create([
            'name' => 'Printing Staff',
            'email' => 'printing@example.com',
            'password' => Hash::make('password'),
            'role' => 'printing',
        ]);

        User::create([
            'name' => 'Press Staff',
            'email' => 'press@example.com',
            'password' => Hash::make('password'),
            'role' => 'press',
        ]);

        User::create([
            'name' => 'QC Staff',
            'email' => 'qc@example.com',
            'password' => Hash::make('password'),
            'role' => 'qc',
        ]);

        User::create([
            'name' => 'Shipping Staff',
            'email' => 'pengiriman@example.com',
            'password' => Hash::make('password'),
            'role' => 'pengiriman',
        ]);
    }
}

<?php
// Setup Instructions (README.md)
?>
# Workflow Management System

## Installation & Setup Instructions

### 1. Create New Laravel Project
```bash
composer create-project laravel/laravel workflow-management
cd workflow-management
```

### 2. Install Laravel UI for Authentication
```bash
composer require laravel/ui
php artisan ui bootstrap --auth
npm install && npm run build
```

### 3. Database Configuration
1. Create database `workflow_management` in MySQL
2. Update `.env` file with your database credentials:
```env
DB_DATABASE=workflow_management
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Create Models, Migrations, Controllers
Run these commands to generate the necessary files:

```bash
# Create Models with migrations
php artisan make:model PurchaseOrder -m
php artisan make:model PoImage -m
php artisan make:model WorkflowStage -m
php artisan make:model StageTransition -m

# Create Controllers
php artisan make:controller AuthController
php artisan make:controller DashboardController
php artisan make:controller PurchaseOrderController --resource
php artisan make:controller WorkflowController

# Create Policy
php artisan make:policy PurchaseOrderPolicy --model=PurchaseOrder

# Create Middleware
php artisan make:middleware CheckRole

# Create Seeder
php artisan make:seeder DatabaseSeeder
```

### 5. Replace File Contents
Replace the contents of the generated files with the code provided in the artifacts above.

### 6. Run Migrations and Seeders
```bash
php artisan migrate
php artisan db:seed
```

### 7. Create Storage Link
```bash
php artisan storage:link
```

### 8. Set Permissions (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

### 9. Start Development Server
```bash
php artisan serve
```

## Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password |
| Desain | desain@example.com | password |
| Printing | printing@example.com | password |
| Press | press@example.com | password |
| QC | qc@example.com | password |
| Pengiriman | pengiriman@example.com | password |

## Features

### 1. Authentication System
- Role-based access control
- Different roles: admin, desain, printing, press, qc, pengiriman

### 2. Dashboard
- Overview of all workflow stages
- Count of orders in each stage
- Statistics for total, active, and completed orders

### 3. Purchase Order Management (Admin Only)
- Create new purchase orders
- Multiple file uploads for design images
- Auto-generated PO numbers

### 4. Workflow System
- 6 stages: Desain → Printing → Press → QC → Pengiriman → Selesai
- Each role can only access their designated stage
- Dynamic workflow progression
- Stage transition tracking

### 5. Stage Management
- Start and complete stage processes
- Add notes to completions
- Transfer orders between stages (Admin only)
- Visual progress tracking

### 6. File Management
- Support for multiple image uploads
- File attachments for PO documents
- Image preview in modals

## System Flow

1. **Admin** creates a new Purchase Order with customer details and design files
2. System automatically creates workflow stages for the PO
3. **Desain team** receives the PO and starts the design process
4. Once design is complete, PO moves to **Printing** stage
5. **Printing team** processes and moves to **Press** stage
6. **Press team** handles pressing and moves to **QC** stage
7. **QC team** performs quality control and moves to **Pengiriman** stage
8. **Pengiriman team** handles shipping and marks as **Selesai** (completed)

## Technical Details

- **Framework**: Laravel 10
- **Database**: MySQL
- **Frontend**: Bootstrap 5 + Blade Templates
- **File Storage**: Laravel Storage (public disk)
- **Authentication**: Laravel built-in authentication
- **Authorization**: Policies and Gates
- **State Management**: Database-driven workflow states

The system follows Laravel best practices and includes proper validation, error handling, and security measures.