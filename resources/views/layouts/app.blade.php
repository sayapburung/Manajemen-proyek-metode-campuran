<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Workflow Management') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            border-radius: 0.5rem;
            margin: 0.2rem 0;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.1);
            color: white;
        }
        .stage-card {
            transition: transform 0.2s;
        }
        .stage-card:hover {
            transform: translateY(-2px);
        }
        .workflow-card {
            border-left: 4px solid;
        }
        .stage-desain { border-left-color: #007bff; }
        .stage-printing { border-left-color: #28a745; }
        .stage-press { border-left-color: #ffc107; }
        .stage-qc { border-left-color: #dc3545; }
        .stage-pengiriman { border-left-color: #6f42c1; }
        .stage-selesai { border-left-color: #20c997; }
        
        /* Kanban Board Styles */
        .kanban-board {
            overflow-x: auto;
            padding-bottom: 20px;
        }
        
        .kanban-column {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            min-height: 600px;
            border: 1px solid #e9ecef;
        }
        
        .kanban-header {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #dee2e6;
        }
        
        .kanban-body {
            max-height: 550px;
            overflow-y: auto;
        }
        
        .kanban-card .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .kanban-card .card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        
        .kanban-image {
            transition: transform 0.2s ease;
        }
        
        .kanban-image:hover {
            transform: scale(1.1);
        }
        
        .kanban-body::-webkit-scrollbar {
            width: 6px;
        }
        
        .kanban-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        .kanban-body::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .kanban-body::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar p-0">
                <div class="position-sticky pt-3">
                    <div class="px-3 pb-3">
                        <h5 class="text-white mb-0">
                            <i class="fas fa-cogs me-2"></i>
                            Workflow Management
                        </h5>
                        <small class="text-white-50">{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</small>
                    </div>
                    
                    <ul class="nav flex-column px-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        
                        @can('access-admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}" href="{{ route('purchase-orders.index') }}">
                                <i class="fas fa-file-alt me-2"></i> Purchase Orders
                            </a>
                        </li>
                        @endcan
                        
                        @if(Auth::user()->canAccessStage('desain'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('workflow.desain') ? 'active' : '' }}" href="{{ route('workflow.desain') }}">
                                <i class="fas fa-paint-brush me-2"></i> Desain/Layout
                            </a>
                        </li>
                        @endif
                        
                        @if(Auth::user()->canAccessStage('printing'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('workflow.printing') ? 'active' : '' }}" href="{{ route('workflow.printing') }}">
                                <i class="fas fa-print me-2"></i> Printing
                            </a>
                        </li>
                        @endif
                        
                        @if(Auth::user()->canAccessStage('press'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('workflow.press') ? 'active' : '' }}" href="{{ route('workflow.press') }}">
                                <i class="fas fa-compress me-2"></i> Press
                            </a>
                        </li>
                        @endif
                        
                        @if(Auth::user()->canAccessStage('qc'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('workflow.qc') ? 'active' : '' }}" href="{{ route('workflow.qc') }}">
                                <i class="fas fa-search me-2"></i> QC
                            </a>
                        </li>
                        @endif
                        
                        @if(Auth::user()->canAccessStage('pengiriman'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('workflow.pengiriman') ? 'active' : '' }}" href="{{ route('workflow.pengiriman') }}">
                                <i class="fas fa-shipping-fast me-2"></i> Pengiriman
                            </a>
                        </li>
                        @endif
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('kanban.index') ? 'active' : '' }}" href="{{ route('kanban.index') }}">
                                <i class="fas fa-columns me-2"></i> Kanban Board
                            </a>
                        </li>
                        
                        <li class="nav-item mt-3">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="pt-3">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('scripts')
</body>
</html>