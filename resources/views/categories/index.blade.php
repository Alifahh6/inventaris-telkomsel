@extends('layouts.app')
@section('title', 'Kategori Barang')
@section('subtitle', 'Kelompokkan barang berdasarkan kategorinya')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @if(auth()->user()->hasRole('admin','staff'))
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
        <h3 class="font-bold text-gray-900 mb-4">Tambah Kategori</h3>
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-3">
            @csrf
            <input type="text" name="name" placeholder="Nama kategori" required
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-500 outline-none">
            @error('name')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
            <button class="w-full bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-lg text-sm font-semibold">Tambah</button>
        </form>
    </div>
    @endif

    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-900 mb-4">Daftar Kategori</h3>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 border-b border-gray-100">
                    <th class="py-2 pr-4">Nama</th>
                    <th class="py-2 pr-4">Jumlah Barang</th>
                    @if(auth()->user()->hasRole('admin','staff'))<th class="py-2 pr-4 text-right">Aksi</th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr class="border-b border-gray-50">
                    <td class="py-3 pr-4 font-medium">{{ $category->name }}</td>
                    <td class="py-3 pr-4 text-gray-500">{{ $category->products_count }} barang</td>
                    @if(auth()->user()->hasRole('admin','staff'))
                    <td class="py-3 pr-4 text-right">
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline text-xs font-medium">Hapus</button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="3" class="py-4 text-center text-gray-400">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $categories->links() }}</div>
    </div>
</div>
@endsection
