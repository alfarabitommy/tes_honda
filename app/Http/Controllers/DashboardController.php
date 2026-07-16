<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use App\Models\MasterPart;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $now = now();

        // 1. Total revenue this month (completed WOs)
        $revenueMonth = WorkOrder::where('StatusWO', 'Selesai')
            ->whereMonth('WaktuWO', $now->month)
            ->whereYear('WaktuWO', $now->year)
            ->sum('TotalBayarKeseluruhan');

        // 2. Active (open) WO count
        $activeWOCount = WorkOrder::where('StatusWO', 'Open')->count();

        // 3. Completed WO count this month
        $completedWOMonthCount = WorkOrder::where('StatusWO', 'Selesai')
            ->whereMonth('WaktuWO', $now->month)
            ->whereYear('WaktuWO', $now->year)
            ->count();

        // 4. Low stock parts (QtyRFS <= 5)
        $lowStockParts = MasterPart::where('QtyRFS', '<=', 5)
            ->orderBy('QtyRFS')
            ->take(5)
            ->get();

        // 5. Recent open WOs with eager-loaded relations
        $recentActiveWOs = WorkOrder::with('formSA.customer', 'mekanik')
            ->where('StatusWO', 'Open')
            ->orderBy('WaktuWO', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'revenueMonth', 'activeWOCount', 'completedWOMonthCount',
            'lowStockParts', 'recentActiveWOs'
        ));
    }
}
