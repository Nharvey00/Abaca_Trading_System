<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Stat cards
        $totalStock     = Inventory::sum('current_stock_kg');
        $lowStockCount  = Inventory::where('current_stock_kg', '>', 0)
                                   ->where('current_stock_kg', '<=', 500)->count();
        $outOfStockCount = Inventory::where('current_stock_kg', '<=', 0)->count();
        $stockInMonth   = StockIn::whereMonth('date_received', now()->month)
                                  ->whereYear('date_received', now()->year)
                                  ->sum('quantity_kg');
        $stockOutMonth  = StockOut::whereMonth('date', now()->month)
                                   ->whereYear('date', now()->year)
                                   ->sum('quantity_kg');
        $supplierCount  = Supplier::count();

        // Inventories for table
        $inventories = Inventory::all();

        // Chart data — last 6 months
        $chartLabels   = [];
        $chartStockIn  = [];
        $chartStockOut = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $chartLabels[]   = $month->format('M Y');
            $chartStockIn[]  = StockIn::whereMonth('date_received', $month->month)
                                       ->whereYear('date_received', $month->year)
                                       ->sum('quantity_kg');
            $chartStockOut[] = StockOut::whereMonth('date', $month->month)
                                        ->whereYear('date', $month->year)
                                        ->sum('quantity_kg');
        }

        // Recent activity
        $recentActivity = [];

        $recentStockIns = StockIn::with('inventory')
                                  ->latest()
                                  ->take(3)
                                  ->get();
        foreach ($recentStockIns as $si) {
            $recentActivity[] = [
                'description' => 'Stock-In: ' . $si->inventory->abaca_type . ' — ' . $si->quantity_kg . ' kg',
                'time'        => $si->created_at->diffForHumans(),
            ];
        }

        $recentStockOuts = StockOut::with('inventory')
                                    ->latest()
                                    ->take(2)
                                    ->get();
        foreach ($recentStockOuts as $so) {
            $recentActivity[] = [
                'description' => 'Stock-Out: ' . $so->inventory->abaca_type . ' — ' . $so->quantity_kg . ' kg (' . $so->reason . ')',
                'time'        => $so->created_at->diffForHumans(),
            ];
        }

        // Alerts
        $alerts = [];
        foreach ($inventories as $inv) {
            if ($inv->current_stock_kg <= 0) {
                $alerts[] = [
                    'type'    => 'danger',
                    'icon'    => 'bi-x-circle-fill',
                    'message' => $inv->abaca_type . ' is out of stock. Restock needed.',
                ];
            } elseif ($inv->current_stock_kg <= 500) {
                $alerts[] = [
                    'type'    => 'warning',
                    'icon'    => 'bi-exclamation-triangle-fill',
                    'message' => $inv->abaca_type . ' is below minimum threshold (500 kg).',
                ];
            }
        }

        return view('home', compact(
            'totalStock', 'lowStockCount', 'outOfStockCount',
            'stockInMonth', 'stockOutMonth', 'supplierCount',
            'inventories', 'chartLabels', 'chartStockIn', 'chartStockOut',
            'recentActivity', 'alerts'
        ));
    }
}