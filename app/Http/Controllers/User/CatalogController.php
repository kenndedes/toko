<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('kategori')->where('stok', '>', 0);

        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%")
                  ->orWhere('penerbit', 'like', "%{$search}%");
            });
        }

        $books = $query->latest()->paginate(12);
        $categories = Kategori::withCount('buku')->get();

        return view('user.catalog.index', compact('books', 'categories'));
    }

    public function show(Buku $book)
    {
        $book->load('kategori');
        $relatedBooks = Buku::where('kategori_id', $book->kategori_id)
            ->where('id', '!=', $book->id)
            ->where('stok', '>', 0)
            ->limit(4)
            ->get();

        $view = auth()->check() ? 'user.catalog.show' : 'public.catalog.show';

        return view($view, compact('book', 'relatedBooks'));
    }
}
