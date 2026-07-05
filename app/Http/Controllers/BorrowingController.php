<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $borrowings = Borrowing::with('details.product', 'handler')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->q, fn ($q) => $q->where('borrower_name', 'like', '%'.$request->q.'%'))
            ->latest('borrow_date')
            ->paginate(10)
            ->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();

        return view('borrowings.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'borrower_name' => ['required', 'string', 'max:255'],
            'borrow_date' => ['required', 'date'],
            'return_date' => ['nullable', 'date', 'after_or_equal:borrow_date'],
            'notes' => ['nullable', 'string'],
            'products' => ['required', 'array', 'min:1'],
            'products.*.product_id' => ['required', 'exists:products,id'],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $borrowing = Borrowing::create([
                'borrower_name' => $validated['borrower_name'],
                'handled_by' => $request->user()->id,
                'borrow_date' => $validated['borrow_date'],
                'return_date' => $validated['return_date'] ?? null,
                'status' => 'dipinjam',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['products'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    abort(422, "Stok {$product->name} tidak mencukupi.");
                }

                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                ]);

                $product->decrement('stock', $item['quantity']);
            }
        });

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load('details.product', 'handler');

        return view('borrowings.show', compact('borrowing'));
    }

    public function returnItem(Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->status === 'dikembalikan') {
            return back()->with('error', 'Barang ini sudah dikembalikan sebelumnya.');
        }

        DB::transaction(function () use ($borrowing) {
            foreach ($borrowing->details as $detail) {
                $detail->product()->increment('stock', $detail->quantity);
            }

            $borrowing->update([
                'status' => 'dikembalikan',
                'actual_return_date' => now(),
            ]);
        });

        return back()->with('success', 'Barang berhasil dikembalikan dan stok telah diperbarui.');
    }

    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        DB::transaction(function () use ($borrowing) {
            if ($borrowing->status === 'dipinjam') {
                foreach ($borrowing->details as $detail) {
                    $detail->product()->increment('stock', $detail->quantity);
                }
            }
            $borrowing->delete();
        });

        return back()->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
