<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class DashboardApiController extends Controller
{
    public function summary(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'total_barang' => Product::sum('stock'),
                'barang_dipinjam' => Borrowing::where('status', 'dipinjam')->count(),
                'barang_tersedia' => Product::where('stock', '>', 0)->count(),
                'total_jenis_barang' => Product::count(),
            ],
        ]);
    }
}
