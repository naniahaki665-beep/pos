@extends('layouts.app')

@section('content')

<div class="py-6">

<div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

    <!-- HEADER -->
    <div style="background:linear-gradient(to right,#334155,#1e3a8a);"
         class="shadow-lg rounded-xl p-6 mb-6">

        <h2 style="color:white;font-size:30px;font-weight:bold;">
            ✏️ Edit Kategori
        </h2>

        <p style="color:#cbd5e1;font-size:18px;margin-top:10px;">
            Perbarui data kategori produk
        </p>

    </div>


    <!-- FORM -->
    <div class="bg-white shadow-lg rounded-xl p-6">

        <form action="{{ route('categories.update',$category) }}" method="POST">

            @csrf
            @method('PUT')

            <!-- NAMA KATEGORI -->
            <div class="mb-5">

                <label class="block font-bold text-gray-700 mb-2">
                    Nama Kategori
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name',$category->name) }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-gray-900 font-semibold focus:ring-2 focus:ring-blue-500 focus:outline-none">

                @error('name')
                    <p class="text-red-500 mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            <!-- DESKRIPSI -->
            <div class="mb-5">

                <label class="block font-bold text-gray-700 mb-2">
                    Deskripsi
                </label>

                <textarea name="description"
                          rows="4"
                          class="w-full border border-gray-300 rounded-xl px-4 py-3 text-gray-900 font-semibold focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description',$category->description) }}</textarea>

                @error('description')
                    <p class="text-red-500 mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            <!-- BUTTON -->
            <div class="flex gap-3">

                <button type="submit"
                style="background:#2563eb;color:white;font-weight:bold;"
                class="px-6 py-3 rounded-xl shadow">

                    💾 Update

                </button>

                <a href="{{ route('categories.index') }}"
                style="background:#64748b;color:white;font-weight:bold;"
                class="px-6 py-3 rounded-xl shadow">

                    ↩ Kembali

                </a>

            </div>

        </form>

    </div>

</div>

</div>

@endsection