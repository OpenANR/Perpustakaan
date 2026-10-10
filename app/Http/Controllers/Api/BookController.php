<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

use function PHPUnit\Framework\isEmpty;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all();

        if ($books->isEmpty()) {
            return response()->json([
                'status' => 'Data buku kosong,'
            ]);
        }

        return response()->json([
            'status' => 'Data berhasil dimuat',
            'data' => $books
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required|nullable',
            'status' => 'required|nullable',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status
        ];

        Book::create($data);
        
        return response()->json([
            'status' => 'Data buku berhasil ditambah.',
            'data' => $data
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $books = Book::find($id);

        if (!$books){
            return response()->json([
                'status' => 'Data buku tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'data' => $books
        ], 200);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required|nullable',
            'status' => 'required|nullable',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status
        ];

        $books = Book::find($id);

        if (!$books){
            return response()->json([
                'status' => 'Data buku tidak ditemukan.'
            ], 404);
        }

        $books->update($data);

        return response()->json([
            'status' => 'Data buku berhasil diperbarui.',
            'data' => $books
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $books = Book::find($id);

        if (!$books){
            return response()->json([
                'status' => 'Data buku tidak ditemukan.'
            ], 404);
        }

        $books->delete();

        return response()->json([
            'status' => 'Data buku berhasil dihapus.',
            'data' => $books
        ], 200);
    }
}
