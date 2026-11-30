<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::withCount('books')->orderBy('name')->paginate(10)]);
    }

    public function create() { return view('admin.categories.form', ['category' => new Category]); }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['code_prefix'] = $data['code_prefix'] ?: Category::makePrefix($data['name']);
        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category) { return view('admin.categories.form', compact('category')); }

    public function update(Request $request, Category $category)
    {
        $data = $this->validated($request, $category);
        // Awalan kode dikunci jika kategori sudah punya buku, agar kode lama tetap konsisten.
        if ($category->books()->exists() || empty($data['code_prefix'])) {
            unset($data['code_prefix']);
        }
        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->books()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh buku, tidak bisa dihapus.');
        }
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $request->merge(['code_prefix' => strtoupper(trim((string) $request->input('code_prefix'))) ?: null]);

        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category?->id)],
            'code_prefix' => ['nullable', 'regex:/^[A-Z]{2,5}$/', Rule::unique('categories')->ignore($category?->id)],
            'description' => 'nullable|string|max:255',
        ], ['code_prefix.regex' => 'Awalan kode harus 2-5 huruf (A-Z) tanpa spasi.']);
    }
}
