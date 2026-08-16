<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = ['supplier', 'purchase_date', 'shipping_cost'];

    public function items() {
        return $this->hasMany(PurchaseItem::class);
    }
}
