<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalBarang = Product::sum('stock');
        $barangDipinjam = Borrowing::where('status', 'dipinjam')->count();
        $barangTersedia = Product::where('stock', '>', 0)->count();
        $totalJenisBarang = Product::count();
        $lowStockProducts = Product::whereColumn('stock', '<=', 'minimum_stock')->get();

        // Grafik peminjaman per bulan (6 bulan terakhir)
        $monthlyBorrowings = Borrowing::selectRaw("DATE_FORMAT(borrow_date, '%Y-%m') as bulan, COUNT(*) as total")
            ->where('borrow_date', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $chartLabels = [];
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $key = $month->format('Y-m');
            $chartLabels[] = $month->translatedFormat('M Y');
            $found = $monthlyBorrowings->firstWhere('bulan', $key);
            $chartData[] = $found ? $found->total : 0;
        }

        $recentBorrowings = Borrowing::with('details.product')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalBarang',
            'barangDipinjam',
            'barangTersedia',
            'totalJenisBarang',
            'lowStockProducts',
            'chartLabels',
            'chartData',
            'recentBorrowings'
        ));
    }
}
