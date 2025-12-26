<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StageTransition extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_order_id',
        'from_stage',
        'to_stage',
        'transitioned_by',
        'notes',
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function transitioner()
    {
        return $this->belongsTo(User::class, 'transitioned_by');
    }
}