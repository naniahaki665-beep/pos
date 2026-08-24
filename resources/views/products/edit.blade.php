@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- HEADER EDIT PRODUK --}}
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-3xl p-6 shadow-xl text-white">
            <h1 class="text-3xl font-black flex items-center gap-2">
                ✏️ Edit Produk
            </h1>
            <p class="text-xs text-blue-100 mt-1">
                Perbarui data produk toko
            </p>
        </div>

        {{-- CONTAINER FORM --}}
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 shadow-2xl">
            <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- GRID KATEGORI & SKU --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- KATEGORI --}}
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">Kategori</label>
                        <select name="category_id" class="w-full bg-[#111827] border border-slate-700 text-white rounded-2xl px-4 py-3 focus:outline-none focus:border-indigo-500 transition">
                            <option value="" class="bg-[#1e293b] text-slate-400">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" class="bg-[#1e293b] text-white" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- SKU --}}
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">SKU</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" placeholder="Contoh: SKU627JZ" 
                               class="w-full bg-[#111827] border border-slate-700 text-white placeholder-slate-500 rounded-2xl px-4 py-3 focus:outline-none focus:border-indigo-500 transition">
                        @error('sku')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- GRID NAMA PRODUK & HARGA BELI --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- NAMA PRODUK --}}
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name', $product->name ?? $product->nama_produk) }}" placeholder="Nama produk" 
                               class="w-full bg-[#111827] border border-slate-700 text-white placeholder-slate-500 rounded-2xl px-4 py-3 focus:outline-none focus:border-indigo-500 transition">
                        @error('name')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- HARGA BELI --}}
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">Harga Beli</label>
                        <input type="number" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" placeholder="0" 
                               class="w-full bg-[#111827] border border-slate-700 text-white placeholder-slate-500 rounded-2xl px-4 py-3 focus:outline-none focus:border-indigo-500 transition">
                        @error('purchase_price')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- GRID HARGA JUAL & STOK --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- HARGA JUAL --}}
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">Harga Jual</label>
                        <input type="number" name="sell_price" value="{{ old('sell_price', $product->sell_price ?? $product->price ?? $product->harga_jual) }}" placeholder="0" 
                               class="w-full bg-[#111827] border border-slate-700 text-white placeholder-slate-500 rounded-2xl px-4 py-3 focus:outline-none focus:border-indigo-500 transition">
                        @error('sell_price')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- STOK --}}
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">Stok</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? $product->stok) }}" placeholder="0" 
                               class="w-full bg-[#111827] border border-slate-700 text-white placeholder-slate-500 rounded-2xl px-4 py-3 focus:outline-none focus:border-indigo-500 transition">
                        @error('stock')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- GRID SATUAN & CHECKBOX PRODUK AKTIF --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
                    {{-- SATUAN --}}
                    <div>
                        <label class="block text-sm font-bold text-white mb-2">Satuan</label>
                        <input type="text" name="unit" value="{{ old('unit', $product->unit) }}" placeholder="pcs" 
                               class="w-full bg-[#111827] border border-slate-700 text-white placeholder-slate-500 rounded-2xl px-4 py-3 focus:outline-none focus:border-indigo-500 transition">
                        @error('unit')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- CHECKBOX PRODUK AKTIF --}}
                    <div class="flex items-center gap-3 pt-6">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" id="is_active" value="1" 
                               {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}
                               class="w-5 h-5 rounded bg-[#111827] border-slate-700 text-indigo-600 focus:ring-indigo-500 accent-indigo-600">
                        <label for="is_active" class="text-sm font-bold text-white cursor-pointer select-none">Produk Aktif</label>
                    </div>
                </div>

                {{-- TOMBOL AKSI (SAMA SEPERTI GAMBAR DENGAN EFFEK GLOW) --}}
                <div class="flex items-center gap-3 pt-6">
                    <button type="submit" 
                            class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold px-6 py-3 rounded-2xl shadow-lg shadow-indigo-500/30 transition flex items-center gap-2">
                        💾 Update Produk
                    </button>
                    <a href="{{ route('products.index') }}" 
                       class="bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold px-6 py-3 rounded-2xl transition flex items-center gap-2">
                        ↩️ Kembali
                    </a>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection