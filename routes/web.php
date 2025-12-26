<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\WorkflowController;
use App\Http\Controllers\KanbanController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return redirect('/dashboard');
});

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Purchase Order routes
    Route::resource('purchase-orders', PurchaseOrderController::class);
    Route::post('/purchase-orders/{purchaseOrder}/update-stage', [PurchaseOrderController::class, 'updateStage'])
         ->name('purchase-orders.update-stage');
    
    // Workflow stage routes
    Route::get('/workflow/waiting', [WorkflowController::class, 'waiting'])->name('workflow.waiting');    
    Route::get('/workflow/desain', [WorkflowController::class, 'desain'])->name('workflow.desain');
    Route::get('/workflow/printing', [WorkflowController::class, 'printing'])->name('workflow.printing');
    Route::get('/workflow/press', [WorkflowController::class, 'press'])->name('workflow.press');
    Route::get('/workflow/qc', [WorkflowController::class, 'qc'])->name('workflow.qc');
    Route::get('/workflow/pengiriman', [WorkflowController::class, 'pengiriman'])->name('workflow.pengiriman');
    // Kanban routes
    Route::get('/kanban', [KanbanController::class, 'index'])->name('kanban.index');
    Route::post('/kanban/update-stage/{purchaseOrder}', [KanbanController::class, 'updateStage'])
         ->name('kanban.update-stage');
});