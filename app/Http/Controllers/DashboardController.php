<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\WorkflowStage;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stages = ['desain', 'printing', 'press', 'qc', 'pengiriman', 'selesai'];
        $stageCounts = [];

        foreach ($stages as $stage) {
            if ($stage === 'selesai') {
                $stageCounts[$stage] = PurchaseOrder::where('current_stage', $stage)
                                                  ->where('active', 2)
                                                  ->count();
            } else {
                $stageCounts[$stage] = PurchaseOrder::where('current_stage', $stage)
                                                  ->where('active', 1)
                                                  ->count();
            }
        }

        $totalOrders = PurchaseOrder::count();
        $activeOrders = PurchaseOrder::where('active', 1)->count();
        $completedOrders = PurchaseOrder::where('active', 2)->count();

        return view('dashboard', compact('stageCounts', 'totalOrders', 'activeOrders', 'completedOrders'));
    }
}
