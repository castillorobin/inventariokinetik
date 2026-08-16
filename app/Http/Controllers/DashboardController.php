<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = SaleItem::sum(DB::raw('unit_price * quantity')) ?? 0;
        $totalCostSold = SaleItem::sum(DB::raw('unit_cost * quantity')) ?? 0;
        $totalProfit = SaleItem::sum('profit') ?? 0;
        
        // Capital activo en inventario (unidades no vendidas al costo adquirido)
        $inventoryValue = PurchaseItem::sum(DB::raw('unit_cost * quantity_remaining')) ?? 0;

        $recentSales = Sale::with('items.product')->latest()->take(5)->get();
        $products = Product::with('purchaseItems')->get();

        return view('dashboard', compact(
            'totalRevenue',
            'totalCostSold',
            'totalProfit',
            'inventoryValue',
            'recentSales',
            'products'
        ));
    }
}