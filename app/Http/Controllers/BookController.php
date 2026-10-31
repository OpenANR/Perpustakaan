<?php

namespace App\Http\Controllers;

use App\Events\BookAdded;
use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use Intervation\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\Resources\JsonApi\RelationResolver;
use Intervention\Image\ImageManager as ImageImageManager;
use Barryvdh\DomPDF\Facade\Pdf;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::latest()->get();
        return view('books.book', compact(['books']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'status'        => 'required',
            'cover_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $file = $request->file('cover_image');

        if ($file) {
            $originalName   = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $ext            = strtolower($file->getClientOriginalExtension());
            $filename     = time() . '_' . preg_replace('/[^A-Za-z0-9\-_]/', '', $originalName) . '.' . $ext;

            $folder = 'books';
            $path = $folder . '/' . $filename;

            $manager = new ImageImageManager(Driver::class);

            $image = $manager->decodePath($file->getRealPath())->cover(800, 800);

            if ($ext === 'png') {
                $encoded = $image->encodeUsingFileExtension('png', quality: 90);
            } else {
                $encoded = $image->encodeUsingFileExtension('jpg', quality: 85);
            }

            Storage::disk('public')->put($path, $encoded->toString());

            $data['cover_image'] = $path;
        }

        $book = Book::create($data);

        event(new BookAdded($book));

        return redirect()->back()->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
            Storage::disk('public')->delete($book->cover_image);
        };

        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus');
    }

    public function print($id){
        $book = Book::findOrFail($id);

        $pdf = Pdf::loadView('books.pdf', compact('book'));

        return $pdf->download('detail-buku-' . $book->id . '.pdf');
    }
}
