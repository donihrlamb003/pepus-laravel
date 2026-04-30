<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\book;

class bookcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = book::all();
        return view('book.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('book.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=> 'required',
            'author'=> 'required',
            'publisher'=> 'required',
            'genre'=> 'required',
        ]);

        book::create($request->all());
        return redirect()->route('book.index')->with('Pesan', 'Buku berhasil ditambahkan!');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(book $book)
    {
        return view('book.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, book $book)
    {
        $request->validate([
            'title'=> 'required',
            'author'=> 'required',
            'publisher'=> 'required',
            'genre'=> 'required',
        ]);

        $book->update($request->all());
        return redirect()->route('book.index')->with('Pesan', 'Buku berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(book $book)
    {
        $book->delete();
        return redirect()->route('book.index')->with('Pesan', 'Buku berhasil dihapus!');
    }
}
