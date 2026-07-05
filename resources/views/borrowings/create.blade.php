@extends('layouts.app')
@section('title', 'Catat Peminjaman Baru')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <form method="POST" action="{{ route('borrowings.store') }}" class="space-y-4" x-data="borrowForm()">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Peminjam</label>
                <input type="text" name="borrower_name" value="{{ old('borrower_name') }}" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-500 outline-none">
                @error('borrower_name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pinjam</label>
                <input type="date" name="borrow_date" value="{{ old('borrow_date', date('Y-m-d')) }}" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-500 outline-none">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Rencana Tanggal Kembali</label>
            <input type="date" name="return_date" value="{{ old('return_date') }}"
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-500 outline-none">
        </div>

        <div>
            <div class="flex items-center justify-between mb-2">
                <label class="block text-sm font-medium text-gray-700">Daftar Barang Dipinjam</label>
                <button type="button" onclick="addRow()" class="text-xs text-red-600 font-semibold">+ Tambah Barang</button>
            </div>
            <div id="product-rows" class="space-y-2">
                <div class="flex gap-2 product-row">
                    <select name="products[0][product_id]" required class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        <option value="">Pilih Barang</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} (Stok: {{ $p->stock }})</option>
                        @endforeach
                    </select>
                    <input type="number" name="products[0][quantity]" min="1" value="1" required placeholder="Qty"
                        class="w-24 rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>
            </div>
            @error('products')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
            <textarea name="notes" rows="2" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-500 outline-none">{{ old('notes') }}</textarea>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold">Simpan Peminjaman</button>
            <a href="{{ route('borrowings.index') }}" class="px-5 py-2.5 rounded-lg text-sm font-semibold text-gray-500 hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>

<script>
    let rowIndex = 1;
    function addRow() {
        const container = document.getElementById('product-rows');
        const row = container.querySelector('.product-row').cloneNode(true);
        row.querySelectorAll('select, input').forEach(el => {
            const name = el.getAttribute('name').replace(/\[\d+\]/, `[${rowIndex}]`);
            el.setAttribute('name', name);
            el.value = el.tagName === 'INPUT' ? 1 : '';
        });
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.innerText = '✕';
        removeBtn.className = 'text-red-500 px-2';
        removeBtn.onclick = () => row.remove();
        row.appendChild(removeBtn);
        container.appendChild(row);
        rowIndex++;
    }
</script>
@endsection
