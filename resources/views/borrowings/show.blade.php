@extends('layouts.app')
@section('title', 'Detail Peminjaman')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-start justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">{{ $borrowing->borrower_name }}</h2>
            <p class="text-sm text-gray-400">Dicatat oleh {{ $borrowing->handler->name ?? '-' }}</p>
        </div>
        <a href="{{ route('borrowings.index') }}" class="text-sm text-gray-500 hover:underline">&larr; Kembali</a>
    </div>

    <dl class="grid grid-cols-2 gap-4 text-sm mb-6">
        <div><dt class="text-gray-400">Tanggal Pinjam</dt><dd class="font-medium">{{ $borrowing->borrow_date->translatedFormat('d M Y') }}</dd></div>
        <div><dt class="text-gray-400">Rencana Kembali</dt><dd class="font-medium">{{ $borrowing->return_date?->translatedFormat('d M Y') ?? '-' }}</dd></div>
        <div><dt class="text-gray-400">Status</dt><dd class="font-medium capitalize">{{ $borrowing->status }}</dd></div>
        <div><dt class="text-gray-400">Tgl Kembali Aktual</dt><dd class="font-medium">{{ $borrowing->actual_return_date?->translatedFormat('d M Y') ?? '-' }}</dd></div>
    </dl>

    <h3 class="font-semibold text-sm mb-2">Daftar Barang</h3>
    <table class="w-full text-sm mb-4">
        <thead><tr class="text-left text-gray-400 border-b"><th class="py-2">Barang</th><th class="py-2">Jumlah</th></tr></thead>
        <tbody>
            @foreach($borrowing->details as $detail)
            <tr class="border-b border-gray-50">
                <td class="py-2">{{ $detail->product->name }}</td>
                <td class="py-2">{{ $detail->quantity }} unit</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($borrowing->notes)
        <p class="text-sm"><span class="text-gray-400">Catatan:</span> {{ $borrowing->notes }}</p>
    @endif

    @if(auth()->user()->hasRole('admin','staff') && $borrowing->status === 'dipinjam')
    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="mt-4">
        @csrf
        <button class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold">Tandai Dikembalikan</button>
    </form>
    @endif
</div>
@endsection
