<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'suggested_price',
        'image',
    ];

    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    // Calcula el stock disponible sumando las unidades restantes de cada lote de compra
    public function getStockAttribute(): int
    {
        return (int) $this->purchaseItems()->sum('quantity_remaining');
    }
}