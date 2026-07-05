@extends('layouts.app')
@section('title', 'Detail Barang')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-start justify-between mb-6">
        <div>
            <p class="text-xs text-gray-400 font-mono">{{ $product->code }}</p>
            <h2 class="text-xl font-bold text-gray-900">{{ $product->name }}</h2>
        </div>
        <a href="{{ route('products.index') }}" class="text-sm text-gray-500 hover:underline">&larr; Kembali</a>
    </div>

    @if($product->image)
        <img src="{{ Storage::url($product->image) }}" class="w-full h-48 object-cover rounded-xl mb-6">
    @endif

    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-400">Kategori</dt><dd class="font-medium">{{ $product->category->name }}</dd></div>
        <div><dt class="text-gray-400">Stok</dt><dd class="font-medium">{{ $product->stock }} unit</dd></div>
        <div><dt class="text-gray-400">Lokasi</dt><dd class="font-medium">{{ $product->location ?? '-' }}</dd></div>
        <div><dt class="text-gray-400">Kondisi</dt><dd class="font-medium capitalize">{{ str_replace('_', ' ', $product->condition) }}</dd></div>
    </dl>
    @if($product->description)
        <div class="mt-4">
            <dt class="text-gray-400 text-sm mb-1">Deskripsi</dt>
            <dd class="text-sm">{{ $product->description }}</dd>
        </div>
    @endif

    <div class="mt-6 pt-6 border-t border-gray-100">
        <h3 class="font-semibold mb-3 text-sm">Riwayat Peminjaman Barang Ini</h3>
        <div class="space-y-2 text-sm">
            @forelse($product->borrowingDetails as $detail)
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <span>{{ $detail->borrowing->borrower_name }}</span>
                    <span class="text-gray-400">{{ $detail->borrowing->borrow_date->translatedFormat('d M Y') }} • {{ $detail->quantity }} unit</span>
                </div>
            @empty
                <p class="text-gray-400">Belum pernah dipinjam.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
