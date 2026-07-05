<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BorrowingApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $borrowings = Borrowing::with('details.product')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest('borrow_date')
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'success' => true,
            'data' => $borrowings,
        ]);
    }

    public function show(Borrowing $borrowing): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $borrowing->load('details.product', 'handler'),
        ]);
    }
}
