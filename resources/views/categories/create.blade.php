@extends('layouts.app')

@section('content')

<style>
    .category-create {
        max-width: 800px;
        margin: 0 auto;
        padding: 30px 20px;
    }

    .category-header {
        background: linear-gradient(135deg, #334155, #1e3a8a);
        padding: 28px;
        border-radius: 14px;
        margin-bottom: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,.12);
    }

    .category-header h2 {
        margin: 0;
        color: white;
        font-size: 30px;
        font-weight: 700;
    }

    .category-header p {
        margin: 8px 0 0;
        color: #dbeafe;
        font-size: 16px;
    }

    .category-form-card {
        background: white;
        padding: 28px;
        border-radius: 14px;
        box-shadow: 0 5px 15px rgba(0,0,0,.10);
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        color: #374151;
        font-weight: 700;
        font-size: 15px;
    }

    .form-input {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        font-size: 15px;
        color: #1f2937;
        background: white;
        outline: none;
        box-sizing: border-box;
    }

    .form-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.15);
    }

    .form-input.error {
        border: 2px solid #ef4444;
        background: #fff7f7;
    }

    .form-textarea {
        width: 100%;
        min-height: 120px;
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        font-size: 15px;
        color: #1f2937;
        resize: vertical;
        outline: none;
        box-sizing: border-box;
    }

    .form-textarea:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.15);
    }

    /* PESAN ERROR DI BAWAH INPUT */
    .field-error {
        margin-top: 8px;
        padding: 10px 12px;
        background: #fef2f2;
        border-left: 4px solid #ef4444;
        border-radius: 6px;
        color: #b91c1c;
        font-size: 14px;
        font-weight: 600;
    }

    .error-summary {
        margin-bottom: 22px;
        padding: 14px 16px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 9px;
        color: #b91c1c;
    }

    .error-summary-title {
        font-weight: 700;
        margin-bottom: 6px;
    }

    .error-summary ul {
        margin: 0;
        padding-left: 20px;
    }

    .button-area {
        display: flex;
        gap: 10px;
        margin-top: 28px;
    }

    .btn-save {
        background: #059669;
        color: white;
        border: none;
        padding: 12px 22px;
        border-radius: 9px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
    }

    .btn-save:hover {
        background: #047857;
    }

    .btn-back {
        background: #64748b;
        color: white;
        padding: 12px 22px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 700;
        font-size: 15px;
    }

    .btn-back:hover {
        background: #475569;
    }

    @media (max-width: 600px) {

        .category-create {
            padding: 20px 12px;
        }

        .category-header {
            padding: 20px;
        }

        .category-header h2 {
            font-size: 24px;
        }

        .category-form-card {
            padding: 20px;
        }

        .button-area {
            flex-direction: column;
        }

        .btn-save,
        .btn-back {
            text-align: center;
        }
    }
</style>


<div class="category-create">

    {{-- HEADER --}}
    <div class="category-header">

        <h2>
            ➕ Tambah Kategori
        </h2>

        <p>
            Tambahkan kategori produk baru
        </p>

    </div>


    {{-- RINGKASAN ERROR --}}
    @if($errors->any())

        <div class="error-summary">

            <div class="error-summary-title">
                ❌ Data belum bisa disimpan.
            </div>

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- FORM --}}
    <div class="category-form-card">

        <form
            action="{{ route('categories.store') }}"
            method="POST"
        >

            @csrf


            {{-- NAMA KATEGORI --}}
            <div class="form-group">

                <label class="form-label">
                    📁 Nama Kategori
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Makanan, Minuman, Alat Tulis"
                    class="form-input @error('name') error @enderror"
                >

                {{-- ERROR KHUSUS NAMA --}}
                @error('name')

                    <div class="field-error">
                        ❌ {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- DESKRIPSI --}}
            <div class="form-group">

                <label class="form-label">
                    📝 Deskripsi
                </label>

                <textarea
                    name="description"
                    class="form-textarea"
                    placeholder="Masukkan deskripsi kategori..."
                >{{ old('description') }}</textarea>

                @error('description')

                    <div class="field-error">
                        ❌ {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- TOMBOL --}}
            <div class="button-area">

                <button
                    type="submit"
                    class="btn-save"
                >
                    💾 Simpan
                </button>

                <a
                    href="{{ route('categories.index') }}"
                    class="btn-back"
                >
                    ↩️ Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection