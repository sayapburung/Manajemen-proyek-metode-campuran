<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\WorkflowStage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KanbanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $stages = ['desain', 'printing', 'press', 'qc', 'pengiriman', 'selesai'];
        $kanbanData = [];

        foreach ($stages as $stage) {
            $query = PurchaseOrder::with(['creator', 'images', 'workflowStages' => function($q) use ($stage) {
                $q->where('stage_name', $stage);
            }])->where('current_stage', $stage);

            // Filter based on user role (non-admin can only see their stage)
            if ($user->role !== 'admin') {
                $query->where('current_stage', $user->role);
            }

            if ($stage === 'selesai') {
                $query->where('active', 2);
            } else {
                $query->where('active', 1);
            }

            $kanbanData[$stage] = $query->latest()->get();
        }

        return view('kanban.index', compact('kanbanData', 'stages'));
    }

    public function updateStage(Request $request, PurchaseOrder $purchaseOrder)
    {
        $validated = $request->validate([
            'action' => 'required|in:start,complete,transfer',
            'to_stage' => 'nullable|in:desain,printing,press,qc,pengiriman,selesai',
            'notes' => 'nullable|string',
        ]);

        $currentStage = $purchaseOrder->getCurrentStageStatus();
        $user = Auth::user();

        if ($validated['action'] === 'start') {
            if (!$user->canAccessStage($purchaseOrder->current_stage)) {
                return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses untuk tahap ini.']);
            }

            $currentStage->update([
                'status' => 'in_progress',
                'started_at' => now(),
                'handled_by' => $user->id,
            ]);

            return response()->json(['success' => true, 'message' => 'Stage berhasil dimulai.']);
        } 
        elseif ($validated['action'] === 'complete') {
            if (!$user->canAccessStage($purchaseOrder->current_stage)) {
                return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses untuk tahap ini.']);
            }

            $currentStage->update([
                'status' => 'completed',
                'completed_at' => now(),
                'notes' => $validated['notes'],
            ]);

            // Auto move to next stage if not selesai
            if ($purchaseOrder->current_stage !== 'selesai') {
                $stages = ['desain', 'printing', 'press', 'qc', 'pengiriman', 'selesai'];
                $currentIndex = array_search($purchaseOrder->current_stage, $stages);
                $nextStage = $stages[$currentIndex + 1] ?? 'selesai';

                $purchaseOrder->update(['current_stage' => $nextStage]);

                if ($nextStage === 'selesai') {
                    $purchaseOrder->update(['active' => 2, 'status' => 'completed']);
                }

                \App\Models\StageTransition::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'from_stage' => $stages[$currentIndex],
                    'to_stage' => $nextStage,
                    'transitioned_by' => $user->id,
                    'notes' => $validated['notes'],
                ]);
            }

            return response()->json(['success' => true, 'message' => 'Stage berhasil diselesaikan.', 'reload' => true]);
        }
        elseif ($validated['action'] === 'transfer' && $user->role === 'admin') {
            $oldStage = $purchaseOrder->current_stage;
            $newStage = $validated['to_stage'];

            $purchaseOrder->update(['current_stage' => $newStage]);

            \App\Models\StageTransition::create([
                'purchase_order_id' => $purchaseOrder->id,
                'from_stage' => $oldStage,
                'to_stage' => $newStage,
                'transitioned_by' => $user->id,
                'notes' => $validated['notes'],
            ]);

            return response()->json(['success' => true, 'message' => 'Order berhasil dipindahkan.', 'reload' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Action tidak valid.']);
    }
}