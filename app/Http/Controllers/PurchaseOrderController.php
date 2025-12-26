<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PoImage;
use App\Models\WorkflowStage;
use App\Models\StageTransition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = PurchaseOrder::with(['creator', 'images']);

        if ($user->role !== 'admin') {
            $query->where('current_stage', $user->role);
        }

        $purchaseOrders = $query->latest()->paginate(10);

        return view('purchase-orders.index', compact('purchaseOrders'));
    }

    public function create()
    {
        $this->authorize('create', PurchaseOrder::class);
        return view('purchase-orders.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', PurchaseOrder::class);

        $validated = $request->validate([
            'nama_konsumen' => 'required|string|max:255',
            'jenis_po' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'jumlah' => 'required|integer|min:1',
            'meteran' => 'required|numeric|min:0',
            'tanggal_order' => 'required|date',
            'deadline' => 'required|date|after_or_equal:tanggal_order',
            'gambar_desain.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $validated['po_number'] = PurchaseOrder::generatePoNumber();
        $validated['created_by'] = Auth::id();

        if ($request->hasFile('file')) {
            $validated['file'] = $request->file('file')->store('po-files', 'public');
        }

        $purchaseOrder = PurchaseOrder::create($validated);

        // Create initial workflow stages
        $stages = ['desain', 'printing', 'press', 'qc', 'pengiriman', 'selesai'];
        foreach ($stages as $stage) {
            WorkflowStage::create([
                'purchase_order_id' => $purchaseOrder->id,
                'stage_name' => $stage,
                'status' => $stage === 'desain' ? 'pending' : 'pending',
            ]);
        }

        // Handle multiple image uploads
        if ($request->hasFile('gambar_desain')) {
            foreach ($request->file('gambar_desain') as $image) {
                $path = $image->store('po-images', 'public');
                PoImage::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'image_path' => $path,
                    'original_name' => $image->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('purchase-orders.index')
                        ->with('success', 'Purchase Order berhasil dibuat.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['creator', 'images', 'workflowStages.handler', 'stageTransitions.transitioner']);
        return view('purchase-orders.show', compact('purchaseOrder'));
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
                return back()->withErrors(['error' => 'Anda tidak memiliki akses untuk tahap ini.']);
            }

            $currentStage->update([
                'status' => 'in_progress',
                'started_at' => now(),
                'handled_by' => $user->id,
            ]);
        } 
        elseif ($validated['action'] === 'complete') {
            if (!$user->canAccessStage($purchaseOrder->current_stage)) {
                return back()->withErrors(['error' => 'Anda tidak memiliki akses untuk tahap ini.']);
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

                StageTransition::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'from_stage' => $stages[$currentIndex],
                    'to_stage' => $nextStage,
                    'transitioned_by' => $user->id,
                    'notes' => $validated['notes'],
                ]);
            }
        }
        elseif ($validated['action'] === 'transfer' && $user->role === 'admin') {
            $oldStage = $purchaseOrder->current_stage;
            $newStage = $validated['to_stage'];

            $purchaseOrder->update(['current_stage' => $newStage]);

            StageTransition::create([
                'purchase_order_id' => $purchaseOrder->id,
                'from_stage' => $oldStage,
                'to_stage' => $newStage,
                'transitioned_by' => $user->id,
                'notes' => $validated['notes'],
            ]);
        }

        return back()->with('success', 'Status berhasil diupdate.');
    }
}