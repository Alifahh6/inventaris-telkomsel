@extends('layouts.app')
@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan kondisi inventaris kantor secara real-time')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-medium">Total Barang (Stok)</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ number_format($totalBarang) }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-xl">📦</div>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-medium">Sedang Dipinjam</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ number_format($barangDipinjam) }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">🔄</div>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-medium">Jenis Barang Tersedia</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ number_format($barangTersedia) }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-xl">✅</div>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-medium">Total Jenis Barang</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ number_format($totalJenisBarang) }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">🗂️</div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-900 mb-1">Grafik Peminjaman per Bulan</h3>
        <p class="text-xs text-gray-400 mb-4">6 bulan terakhir</p>
        <canvas id="borrowingChart" height="120"></canvas>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-900 mb-1">⚠️ Stok Menipis</h3>
        <p class="text-xs text-gray-400 mb-4">Barang di bawah batas minimum</p>
        <div class="space-y-3 max-h-64 overflow-y-auto">
            @forelse($lowStockProducts as $item)
                <div class="flex items-center justify-between text-sm border-b border-gray-50 pb-2">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $item->name }}</p>
                        <p class="text-xs text-gray-400">{{ $item->code }}</p>
                    </div>
                    <span class="px-2 py-1 rounded-full bg-red-50 text-red-600 text-xs font-bold">{{ $item->stock }} unit</span>
                </div>
            @empty
                <p class="text-sm text-gray-400">Semua stok dalam kondisi aman 👍</p>
            @endforelse
        </div>
    </div>
</div>

<div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <h3 class="font-bold text-gray-900 mb-4">Peminjaman Terbaru</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 border-b border-gray-100">
                    <th class="py-2 pr-4">Peminjam</th>
                    <th class="py-2 pr-4">Barang</th>
                    <th class="py-2 pr-4">Tgl Pinjam</th>
                    <th class="py-2 pr-4">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBorrowings as $b)
                <tr class="border-b border-gray-50">
                    <td class="py-2.5 pr-4 font-medium">{{ $b->borrower_name }}</td>
                    <td class="py-2.5 pr-4 text-gray-500">{{ $b->details->pluck('product.name')->implode(', ') }}</td>
                    <td class="py-2.5 pr-4 text-gray-500">{{ $b->borrow_date->translatedFormat('d M Y') }}</td>
                    <td class="py-2.5 pr-4">
                        @if($b->status === 'dipinjam')
                            <span class="px-2 py-1 rounded-full bg-amber-50 text-amber-600 text-xs font-semibold">Dipinjam</span>
                        @elseif($b->status === 'dikembalikan')
                            <span class="px-2 py-1 rounded-full bg-green-50 text-green-600 text-xs font-semibold">Dikembalikan</span>
                        @else
                            <span class="px-2 py-1 rounded-full bg-red-50 text-red-600 text-xs font-semibold">Terlambat</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="py-4 text-center text-gray-400">Belum ada data peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    const ctx = document.getElementById('borrowingChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: @json($chartData),
                borderColor: '#dc2626',
                backgroundColor: 'rgba(220,38,38,0.1)',
                tension: 0.35,
                fill: true,
                pointRadius: 4,
                pointBackgroundColor: '#dc2626'
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>
@endsection
