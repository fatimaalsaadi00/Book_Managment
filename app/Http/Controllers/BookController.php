<?php

namespace App\Http\Controllers;

use App\Http\Requests\Books\StoreBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $books = Book::all();
         return response()->json($books);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request)
    {
        $data = $request ->validated();
        $book = Book::create($data);
        return response()->json($book);

        }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $book = Book::where('id', $id)->get();
         return response()->json($book);
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreBookRequest $request, string $id)
    {
        $data = $request->validated();

        $book = Book::where('id', $id)->firstOrFail();
        $book->update($data);
        return response()->json($book);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::where('id',$id)->firstOrFail();
        $book ->delete();
    }
}
