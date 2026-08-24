<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Kategori --}}
    <div>
        <label class="block font-medium mb-1">Kategori</label>
        <select name="category_id" class="w-full border rounded px-3 py-2">
            <option value="">-- Pilih Kategori --</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach

        </select>

        @error('category_id')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- SKU --}}
    <div>
        <label class="block font-medium mb-1">SKU</label>
        <input
            type="text"
            name="sku"
            value="{{ old('sku', $product->sku ?? '') }}"
            class="w-full border rounded px-3 py-2">

        @error('sku')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Nama --}}
    <div>
        <label class="block font-medium mb-1">Nama Produk</label>
        <input
            type="text"
            name="name"
            value="{{ old('name', $product->name ?? '') }}"
            class="w-full border rounded px-3 py-2">

        @error('name')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Harga Beli --}}
    <div>
        <label class="block font-medium mb-1">Harga Beli</label>
        <input
            type="number"
            name="purchase_price"
            value="{{ old('purchase_price', $product->purchase_price ?? '') }}"
            class="w-full border rounded px-3 py-2">

        @error('purchase_price')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Harga Jual --}}
    <div>
        <label class="block font-medium mb-1">Harga Jual</label>
        <input
            type="number"
            name="sell_price"
            value="{{ old('sell_price', $product->sell_price ?? '') }}"
            class="w-full border rounded px-3 py-2">

        @error('sell_price')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Stok --}}
    <div>
        <label class="block font-medium mb-1">Stok</label>
        <input
            type="number"
            name="stock"
            value="{{ old('stock', $product->stock ?? '') }}"
            class="w-full border rounded px-3 py-2">

        @error('stock')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Satuan --}}
    <div>
        <label class="block font-medium mb-1">Satuan</label>
        <input
            type="text"
            name="unit"
            value="{{ old('unit', $product->unit ?? '') }}"
            class="w-full border rounded px-3 py-2">

        @error('unit')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Status --}}
    <div class="flex items-center mt-8">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>

        <label class="ml-2">
            Produk Aktif
        </label>
    </div>

</div>