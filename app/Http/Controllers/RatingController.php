<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class RatingController extends BaseController
{
    public function create()
    {
        $authors = Author::orderBy('name')->get();
        $ratings = range(1, 10);
        
        return view('ratings.create', compact('authors', 'ratings'));
    }
    
    public function getBooksByAuthor(Request $request)
    {
        $authorId = $request->input('author_id');
        $books = Book::where('author_id', $authorId)->orderBy('name')->get(['id', 'name']);
        
        return response()->json($books);
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'author_id' => 'required|exists:authors,id',
            'book_id' => 'required|exists:books,id',
            'rating' => 'required|integer|min:1|max:10',
        ]);
        
        Rating::create([
            'book_id' => $request->book_id,
            'value' => $request->rating,
        ]);
        
        return redirect()->route('books.index')->with('success', 'Rating submitted successfully!');
    }
}
