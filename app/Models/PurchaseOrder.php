<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'po_number',
        'nama_konsumen',
        'jenis_po',
        'file',
        'jumlah',
        'meteran',
        'tanggal_order',
        'deadline',
        'status',
        'current_stage',
        'active',
        'created_by',
    ];

    protected $casts = [
        'tanggal_order' => 'date',
        'deadline' => 'date',
        'meteran' => 'decimal:2',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function images()
    {
        return $this->hasMany(PoImage::class);
    }

    public function workflowStages()
    {
        return $this->hasMany(WorkflowStage::class);
    }

    public function stageTransitions()
    {
        return $this->hasMany(StageTransition::class);
    }

    public function getCurrentStageStatus()
    {
        return $this->workflowStages()
                   ->where('stage_name', $this->current_stage)
                   ->first();
    }

    public static function generatePoNumber()
    {
        $lastPo = static::orderBy('id', 'desc')->first();
        $number = $lastPo ? intval(substr($lastPo->po_number, 3)) + 1 : 1;
        return 'PO-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}