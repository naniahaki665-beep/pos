<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori.
     */
    public function index()
    {
        $categories = Category::latest()->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Menampilkan form tambah kategori.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Menyimpan kategori baru.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'max:100',
                    'unique:categories,name',
                ],
                'description' => 'nullable|string', // Ditambahkan validasi deskripsi
            ],
            [
                'name.required' => 'Nama kategori wajib diisi.',
                'name.string' => 'Nama kategori harus berupa teks.',
                'name.max' => 'Nama kategori maksimal 100 karakter.',
                'name.unique' => 'Nama kategori sudah digunakan. Silakan gunakan nama lain.',
            ]
        );

        Category::create([
            'name' => $request->name,
            'description' => $request->description, // Ditambahkan agar tersimpan ke database
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kategori.
     */
    public function show(Category $category)
    {
        return view('categories.form', compact('category'));
    }

    /**
     * Menampilkan form edit kategori.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Memperbarui kategori.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'max:100',
                    Rule::unique('categories', 'name')
                        ->ignore($category->id),
                ],
                'description' => 'nullable|string', // Ditambahkan validasi deskripsi
            ],
            [
                'name.required' => 'Nama kategori wajib diisi.',
                'name.string' => 'Nama kategori harus berupa teks.',
                'name.max' => 'Nama kategori maksimal 100 karakter.',
                'name.unique' => 'Nama kategori sudah digunakan. Silakan gunakan nama lain.',
            ]
        );

        $category->update([
            'name' => $request->name,
            'description' => $request->description, // Ditambahkan agar deskripsi ikut terupdate
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori.
     */
    public function destroy(Category $category)
    {
        // Cek apakah kategori masih memiliki hubungan dengan produk
        if ($category->products()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Kategori ini tidak dapat dihapus karena masih memiliki produk.');
        }

        // Hapus kategori jika tidak memiliki produk
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}