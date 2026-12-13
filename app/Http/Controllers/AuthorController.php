<?php

namespace App\Http\Controllers;

use App\Http\Requests\Authors\StoreAuthorRequest;
use App\Http\Requests\Authors\UpdateAuthorRequest;
use App\Http\Requests\Books\StoreBookRequest;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authors = Author::all();
        return response()->json($authors);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAuthorRequest $request)
    {
        $data = $request->validated();
        $author = Author::create($data);
        return response()->json($author, 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $author = Author::where('id', $id)->firstOrFail();
        return response()->json($author);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAuthorRequest $request, string $id)
    {
        $data = $request->validated();
        $author = Author::where('id', $id)->firstOrFail();
        $author->update($data);
        return response()->json($author);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $author = Author::where('id', $id)->firstOrFail();
        $author->delete();
        return response()->json(['message' => 'Author deleted successfully']);
    }
    public function books(string $authorId)
    {
        $author = Author::where('id', $authorId)->firstOrFail();
        $books = $author->books;
        return response()->json($books);
    }
    public function storeBook(StoreBookRequest $request, string $authorId)
    {
        $author = Author::where('id', $authorId)->firstOrFail();
        $data = $request->validated();
        $book = $author->books()->create($data);
        return response()->json($book, 201);
    }
}
