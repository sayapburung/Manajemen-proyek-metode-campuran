<?php

namespace App\Policies;

use App\Models\PurchaseOrder;
use App\Models\User;

class PurchaseOrderPolicy
{
    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, PurchaseOrder $purchaseOrder)
    {
        return true;
    }

    public function create(User $user)
    {
        return $user->role === 'admin';
    }

    public function update(User $user, PurchaseOrder $purchaseOrder)
    {
        return $user->role === 'admin' || $user->canAccessStage($purchaseOrder->current_stage);
    }

    public function delete(User $user, PurchaseOrder $purchaseOrder)
    {
        return $user->role === 'admin';
    }
}