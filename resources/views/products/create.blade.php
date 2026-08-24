@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-violet-600 to-indigo-600 rounded-2xl shadow-lg p-6 mb-6">
        <h2 class="text-2xl font-extrabold text-white flex items-center gap-2">
            🛒 Tambah Produk
        </h2>
        <p class="text-indigo-100 text-sm mt-1">
            Tambahkan produk baru ke dalam toko
        </p>
    </div>

    {{-- PESAN ERROR --}}
    @if ($errors->any())
        <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 mb-6">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-xl">❌</span>
                <h3 class="font-bold text-red-400">
                    Data belum bisa disimpan.
                </h3>
            </div>
            <ul class="list-disc list-inside text-red-300 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <div class="bg-[#151c2c] border border-[#28334e] rounded-2xl shadow-xl p-6">
        <form action="{{ route('products.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- KATEGORI --}}
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-2">
                    📁 Kategori
                </label>
                <select
                    name="category_id"
                    class="w-full bg-[#0b0f19] border border-[#28334e] text-slate-100 rounded-xl px-4 py-3 focus:outline-none focus:border-violet-500 transition-colors"
                >
                    <option value="" disabled {{ old('category_id') ? '' : 'selected' }} class="text-slate-500">
                        -- Pilih Kategori --
                    </option>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            class="bg-[#151c2c] text-slate-100"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-400 text-sm mt-1">❌ {{ $message }}</p>
                @enderror
            </div>

            {{-- SKU --}}
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-2">
                    🏷️ SKU
                </label>
                <input
                    type="text"
                    name="sku"
                    value="{{ old('sku') }}"
                    placeholder="Contoh: SKU001"
                    class="w-full bg-[#0b0f19] border border-[#28334e] text-slate-100 placeholder-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:border-violet-500 transition-colors @error('sku') border-red-500 @enderror"
                >
                @error('sku')
                    <p class="text-red-400 text-sm mt-1">❌ {{ $message }}</p>
                @enderror
            </div>

            {{-- NAMA PRODUK --}}
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-2">
                    📦 Nama Produk
                </label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nama produk"
                    class="w-full bg-[#0b0f19] border border-[#28334e] text-slate-100 placeholder-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:border-violet-500 transition-colors @error('name') border-red-500 @enderror"
                >
                @error('name')
                    <p class="text-red-400 text-sm mt-1">❌ {{ $message }}</p>
                @enderror
            </div>

            {{-- HARGA BELI & HARGA JUAL GRID --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- HARGA BELI --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-2">
                        💰 Harga Beli
                    </label>
                    <input
                        type="number"
                        name="purchase_price"
                        value="{{ old('purchase_price') }}"
                        placeholder="Contoh: 10000"
                        min="0"
                        class="w-full bg-[#0b0f19] border border-[#28334e] text-slate-100 placeholder-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:border-violet-500 transition-colors @error('purchase_price') border-red-500 @enderror"
                    >
                    @error('purchase_price')
                        <p class="text-red-400 text-sm mt-1">❌ {{ $message }}</p>
                    @enderror
                </div>

                {{-- HARGA JUAL --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-2">
                        💵 Harga Jual
                    </label>
                    <input
                        type="number"
                        name="sell_price"
                        value="{{ old('sell_price') }}"
                        placeholder="Contoh: 15000"
                        min="0"
                        class="w-full bg-[#0b0f19] border border-[#28334e] text-slate-100 placeholder-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:border-violet-500 transition-colors @error('sell_price') border-red-500 @enderror"
                    >
                    @error('sell_price')
                        <p class="text-red-400 text-sm mt-1">❌ {{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- STOK & SATUAN GRID --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- STOK --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-2">
                        📊 Stok
                    </label>
                    <input
                        type="number"
                        name="stock"
                        value="{{ old('stock') }}"
                        placeholder="Jumlah stok"
                        min="0"
                        class="w-full bg-[#0b0f19] border border-[#28334e] text-slate-100 placeholder-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:border-violet-500 transition-colors @error('stock') border-red-500 @enderror"
                    >
                    @error('stock')
                        <p class="text-red-400 text-sm mt-1">❌ {{ $message }}</p>
                    @enderror
                </div>

                {{-- SATUAN --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-2">
                        📏 Satuan
                    </label>
                    <input
                        type="text"
                        name="unit"
                        value="{{ old('unit') }}"
                        placeholder="Contoh: PCS, KG, BOTOL"
                        class="w-full bg-[#0b0f19] border border-[#28334e] text-slate-100 placeholder-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:border-violet-500 transition-colors @error('unit') border-red-500 @enderror"
                    >
                    @error('unit')
                        <p class="text-red-400 text-sm mt-1">❌ {{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- STATUS --}}
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-2">
                    🔘 Status
                </label>
                <select
                    name="is_active"
                    class="w-full bg-[#0b0f19] border border-[#28334e] text-slate-100 rounded-xl px-4 py-3 focus:outline-none focus:border-violet-500 transition-colors"
                >
                    <option value="1" class="bg-[#151c2c]" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                        Produk Aktif
                    </option>
                    <option value="0" class="bg-[#151c2c]" {{ old('is_active') == '0' ? 'selected' : '' }}>
                        Produk Tidak Aktif
                    </option>
                </select>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="flex items-center gap-3 pt-4 border-t border-[#28334e]">
                <button
                    type="submit"
                    class="px-6 py-3 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-bold rounded-xl transition-all shadow-lg shadow-indigo-500/25 flex items-center gap-2"
                >
                    💾 Simpan Produk
                </button>
                <a
                    href="{{ route('products.index') }}"
                    class="px-6 py-3 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl transition-all flex items-center gap-2"
                >
                    ↩️ Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection