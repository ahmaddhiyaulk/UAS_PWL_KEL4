<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->search($request->q)
            ->when($request->category_id, fn ($q, $c) => $q->where('category_id', $c))
            ->orderBy('title')->paginate(10)->withQueryString();

        return view('admin.books.index', ['books' => $books, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.books.form', ['book' => new Book, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        $book = DB::transaction(function () use ($data) {
            // Kunci baris kategori agar dua admin tidak mendapat nomor kode yang sama.
            $category = Category::whereKey($data['category_id'])->lockForUpdate()->firstOrFail();
            $data['code'] = $category->nextBookCode();

            return Book::create($data);
        });

        return redirect()->route('admin.books.index')->with('success', "Buku berhasil ditambahkan dengan kode {$book->code}.");
    }

    /** Pratinjau kode otomatis untuk form (kode final ditetapkan saat disimpan). */
    public function nextCode(Request $request)
    {
        $category = Category::find($request->query('category_id'));
        if (! $category) {
            return response()->json(['code' => '']);
        }

        $book = Book::find($request->query('book'));
        if ($book && (int) $book->category_id === (int) $category->id) {
            return response()->json(['code' => $book->code]);
        }

        return response()->json(['code' => $category->nextBookCode()]);
    }

    public function edit(Book $book)
    {
        return view('admin.books.form', ['book' => $book, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validated($request, $book);
        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        DB::transaction(function () use ($book, $data) {
            // Kode hanya berganti bila kategori buku diubah.
            if ((int) $data['category_id'] !== (int) $book->category_id) {
                $data['code'] = Category::whereKey($data['category_id'])->lockForUpdate()->firstOrFail()->nextBookCode();
            }
            $book->update($data);
        });

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }
        $book->delete();

        return back()->with('success', 'Buku berhasil dihapus.');
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'author' => 'required|string|max:150',
            'publisher' => 'nullable|string|max:150',
            'year' => 'nullable|integer|min:1900|max:'.(date('Y') + 1),
            'category_id' => 'required|exists:categories,id',
            'buy_price' => 'required|integer|min:0',
            'sell_price' => 'required|integer|min:0|gte:buy_price',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'cover' => 'nullable|image|max:2048',
        ]);
        unset($data['cover']);

        return $data;
    }
}
