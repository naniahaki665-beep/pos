<div class="bg-white shadow-lg rounded-xl p-6">

    <!-- Nama Kategori -->
    <div class="mb-4">

        <label class="block font-semibold text-gray-700 mb-2">
            Nama Kategori
        </label>

        <input 
            type="text"
            name="name"
            value="{{ old('name', $category->name ?? '') }}"
            class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan nama kategori"
        >

        @error('name')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror

    </div>



    <!-- Deskripsi -->
    <div class="mb-4">

        <label class="block font-semibold text-gray-700 mb-2">
            Deskripsi
        </label>


        <textarea
            name="description"
            rows="4"
            class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan deskripsi kategori"
        >{{ old('description', $category->description ?? '') }}</textarea>


        @error('description')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror

    </div>



    <!-- Tombol -->
    <div class="flex gap-3">

        <button 
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
            💾 Simpan
        </button>


        <a href="{{ route('categories.index') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg shadow">
            ↩️ Kembali
        </a>

    </div>


</div>