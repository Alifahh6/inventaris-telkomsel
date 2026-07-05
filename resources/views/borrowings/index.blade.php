@extends('layouts.app')
@section('title', 'Peminjaman Barang')
@section('subtitle', 'Kelola peminjaman dan pengembalian barang')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-1 gap-2 max-w-lg">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama peminjam..."
                class="flex-1 rounded-lg border border-gray-300 px-4 py-2 text-sm focus:ring-2 focus:ring-red-500 outline-none">
            <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="dipinjam" {{ request('status')=='dipinjam'?'selected':'' }}>Dipinjam</option>
                <option value="dikembalikan" {{ request('status')=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                <option value="terlambat" {{ request('status')=='terlambat'?'selected':'' }}>Terlambat</option>
            </select>
            <button class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-medium">Cari</button>
        </form>
        @if(auth()->user()->hasRole('admin','staff'))
        <a href="{{ route('borrowings.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap">
            + Catat Peminjaman
        </a>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 border-b border-gray-100">
                    <th class="py-3 pr-4">Peminjam</th>
                    <th class="py-3 pr-4">Barang</th>
                    <th class="py-3 pr-4">Tgl Pinjam</th>
                    <th class="py-3 pr-4">Rencana Kembali</th>
                    <th class="py-3 pr-4">Status</th>
                    <th class="py-3 pr-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $b)
                <tr class="border-b border-gray-50">
                    <td class="py-3 pr-4 font-medium">{{ $b->borrower_name }}</td>
                    <td class="py-3 pr-4 text-gray-500">{{ $b->details->pluck('product.name')->implode(', ') }}</td>
                    <td class="py-3 pr-4 text-gray-500">{{ $b->borrow_date->translatedFormat('d M Y') }}</td>
                    <td class="py-3 pr-4 text-gray-500">{{ $b->return_date?->translatedFormat('d M Y') ?? '-' }}</td>
                    <td class="py-3 pr-4">
                        @if($b->status === 'dipinjam')
                            <span class="px-2 py-1 rounded-full bg-amber-50 text-amber-600 text-xs font-semibold">Dipinjam</span>
                        @elseif($b->status === 'dikembalikan')
                            <span class="px-2 py-1 rounded-full bg-green-50 text-green-600 text-xs font-semibold">Dikembalikan</span>
                        @else
                            <span class="px-2 py-1 rounded-full bg-red-50 text-red-600 text-xs font-semibold">Terlambat</span>
                        @endif
                    </td>
                    <td class="py-3 pr-4 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('borrowings.show', $b) }}" class="text-blue-600 hover:underline text-xs font-medium">Detail</a>
                        @if(auth()->user()->hasRole('admin','staff') && $b->status === 'dipinjam')
                        <form action="{{ route('borrowings.return', $b) }}" method="POST" class="inline">
                            @csrf
                            <button class="text-green-600 hover:underline text-xs font-medium">Kembalikan</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="py-6 text-center text-gray-400">Belum ada data peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $borrowings->links() }}</div>
</div>
@endsection
