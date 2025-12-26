<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkflowController extends Controller
{
    public function desain()
    {
        return $this->stageView('desain');
    }

    public function printing()
    {
        return $this->stageView('printing');
    }

    public function press()
    {
        return $this->stageView('press');
    }

    public function qc()
    {
        return $this->stageView('qc');
    }

    public function pengiriman()
    {
        return $this->stageView('pengiriman');
    }

    private function stageView($stage)
    {
        $user = Auth::user();
        
        if (!$user->canAccessStage($stage)) {
            abort(403, 'Akses ditolak.');
        }

        $orders = PurchaseOrder::with(['creator', 'images', 'workflowStages'])
                               ->where('current_stage', $stage)
                               ->where('active', 1)
                               ->latest()
                               ->paginate(10);

        return view('workflow.stage', compact('orders', 'stage'));
    }
}