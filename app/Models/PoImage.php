<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_order_id',
        'image_path',
        'original_name',
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }
}