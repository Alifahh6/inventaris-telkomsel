@extends('layouts.app')
@section('title', 'Master Data Barang')
@section('subtitle', 'Kelola data aset dan inventaris kantor')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-1 gap-2 max-w-lg">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama barang..."
                class="flex-1 rounded-lg border border-gray-300 px-4 py-2 text-sm focus:ring-2 focus:ring-red-500 outline-none">
            <select name="category_id" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-medium">Cari</button>
        </form>
        <a href="{{ route('products.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap">
            + Tambah Barang
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 border-b border-gray-100">
                    <th class="py-3 pr-4">Kode</th>
                    <th class="py-3 pr-4">Nama Barang</th>
                    <th class="py-3 pr-4">Kategori</th>
                    <th class="py-3 pr-4">Stok</th>
                    <th class="py-3 pr-4">Lokasi</th>
                    <th class="py-3 pr-4">Kondisi</th>
                    <th class="py-3 pr-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="border-b border-gray-50 hover:bg-gray-50/50">
                    <td class="py-3 pr-4 font-mono text-xs text-gray-500">{{ $product->code }}</td>
                    <td class="py-3 pr-4 font-medium">{{ $product->name }}</td>
                    <td class="py-3 pr-4 text-gray-500">{{ $product->category->name }}</td>
                    <td class="py-3 pr-4">
                        <span class="font-semibold {{ $product->isLowStock() ? 'text-red-600' : 'text-gray-800' }}">{{ $product->stock }}</span>
                        @if($product->isLowStock())<span class="text-xs text-red-500">⚠️</span>@endif
                    </td>
                    <td class="py-3 pr-4 text-gray-500">{{ $product->location ?? '-' }}</td>
                    <td class="py-3 pr-4">
                        @php
                            $condColor = ['baik' => 'green', 'rusak_ringan' => 'amber', 'rusak_berat' => 'red'][$product->condition];
                            $condLabel = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'][$product->condition];
                        @endphp
                        <span class="px-2 py-1 rounded-full bg-{{ $condColor }}-50 text-{{ $condColor }}-600 text-xs font-semibold">{{ $condLabel }}</span>
                    </td>
                    <td class="py-3 pr-4 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:underline text-xs font-medium">Detail</a>
                        <a href="{{ route('products.edit', $product) }}" class="text-amber-600 hover:underline text-xs font-medium">Edit</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Hapus barang ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline text-xs font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="py-6 text-center text-gray-400">Belum ada data barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
</div>
@endsection
