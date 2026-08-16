<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
   protected $fillable = [
        'sale_id',
        'product_id',
        'purchase_item_id',
        'quantity',
        'unit_price',
        'unit_cost',
        'profit',
    ];

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function purchaseItem() {
        return $this->belongsTo(PurchaseItem::class);
    }

    public function sale() {
        return $this->belongsTo(Sale::class);
    }
}
