<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('items.product')->latest()->get();
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::all()->filter(fn($p) => $p->stock > 0);
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'channel' => 'required|string|max:100',
            'sale_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $sale = Sale::create([
                    'channel' => $request->channel,
                    'sale_date' => $request->sale_date,
                ]);

                foreach ($request->items as $item) {
                    $qtyNeeded = (int) $item['quantity'];
                    $unitPrice = (float) $item['unit_price'];

                    // Buscar lotes disponibles ordenados del más antiguo al más reciente (FIFO)
                    $batches = PurchaseItem::where('product_id', $item['product_id'])
                        ->where('quantity_remaining', '>', 0)
                        ->orderBy('created_at', 'asc')
                        ->lockForUpdate()
                        ->get();

                    $totalAvailable = $batches->sum('quantity_remaining');
                    if ($totalAvailable < $qtyNeeded) {
                        $product = Product::find($item['product_id']);
                        throw new Exception("Stock insuficiente para: {$product->name}. Disponible: {$totalAvailable}");
                    }

                    foreach ($batches as $batch) {
                        if ($qtyNeeded <= 0) {
                            break;
                        }

                        $take = min($qtyNeeded, $batch->quantity_remaining);
                        $profit = ($unitPrice - $batch->unit_cost) * $take;

                        SaleItem::create([
                            'sale_id' => $sale->id,
                            'product_id' => $item['product_id'],
                            'purchase_item_id' => $batch->id,
                            'quantity' => $take,
                            'unit_price' => $unitPrice,
                            'unit_cost' => $batch->unit_cost,
                            'profit' => $profit,
                        ]);

                        $batch->decrement('quantity_remaining', $take);
                        $qtyNeeded -= $take;
                    }
                }
            });

            return redirect()->route('sales.index')->with('success', 'Venta registrada exitosamente.');
        } catch (Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }
}