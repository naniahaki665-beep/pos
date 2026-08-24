@extends('layouts.app')

@section('content')
<div class="space-y-6 text-slate-100">

    {{-- HEADER HALAMAN & FORM CARI + TAMBAH KATEGORI --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-800 p-6 rounded-3xl border border-slate-700/60 shadow-xl">
        <div>
            <h1 class="text-2xl font-black text-white">Data Kategori</h1>
            <p class="text-xs text-slate-400 mt-1">Kelola kategori produk toko dengan mudah.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            {{-- FORM PENCARIAN --}}
            <form method="GET" action="{{ route('categories.index') }}" class="flex items-center bg-slate-900/80 border border-slate-700 rounded-2xl px-3 py-1.5 text-xs">
                <svg class="w-4 h-4 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..." class="bg-transparent text-white border-none focus:outline-none text-xs w-36 sm:w-48 placeholder-slate-500">
                <button type="submit" class="bg-purple-600 hover:bg-purple-500 text-white font-bold px-3 py-1.5 rounded-xl text-xs transition">
                    Cari
                </button>
            </form>

            {{-- TOMBOL TAMBAH KATEGORI --}}
            <a href="{{ route('categories.create') }}" class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold px-5 py-2.5 rounded-2xl text-xs transition shadow-md shadow-emerald-900/30 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Kategori
            </a>
        </div>
    </div>

    {{-- ALERT PESAN ERROR (GAGAL HAPUS KARENA MASIH ADA PRODUK) --}}
    @if(session('error'))
        <div class="bg-rose-500/15 border border-rose-500/40 text-rose-300 p-4 rounded-2xl text-xs flex items-center justify-between shadow-lg">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-400 hover:text-white font-bold text-base leading-none">&times;</button>
        </div>
    @endif

    {{-- ALERT PESAN SUKSES --}}
    @if(session('success'))
        <div class="bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 p-4 rounded-2xl text-xs flex items-center justify-between shadow-lg">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white font-bold text-base leading-none">&times;</button>
        </div>
    @endif

    {{-- TABEL DATA KATEGORI --}}
    <div class="bg-slate-800 rounded-3xl p-6 shadow-xl border border-slate-700/60">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-700/50 text-slate-200 uppercase text-[11px] font-bold">
                    <tr>
                        <th class="p-4 rounded-l-xl w-16">No</th>
                        <th class="p-4 w-64">Nama Kategori</th>
                        <th class="p-4">Deskripsi</th>
                        <th class="p-4 text-center rounded-r-xl w-48">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-700/30 transition-colors">
                            <td class="p-4 font-bold text-slate-400">
                                {{ method_exists($categories, 'firstItem') ? $categories->firstItem() + $loop->index : $loop->iteration }}
                            </td>
                            <td class="p-4 font-semibold text-white capitalize">
                                <div class="flex items-center gap-2">
                                    <span class="p-2 bg-purple-900/50 border border-purple-500/30 rounded-xl text-purple-300">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                                    </span>
                                    {{ $category->name }}
                                </div>
                            </td>
                            <td class="p-4 text-xs text-slate-400 max-w-md">
                                {{ $category->description ?? $category->deskripsi ?? 'Tidak ada deskripsi.' }}
                            </td>
                            <td class="p-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('categories.edit', $category->id) }}" class="bg-indigo-600/80 hover:bg-indigo-500 text-white px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-600/80 hover:bg-rose-500 text-white px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-slate-500 text-xs">
                                Belum ada data kategori tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if(method_exists($categories, 'links'))
            <div class="mt-6">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

</div>
@endsection