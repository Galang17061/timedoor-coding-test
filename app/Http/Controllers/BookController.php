<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller as BaseController;

class BookController extends BaseController
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $limit = $request->input('limit', 10);
        
        $books = Book::with(['author', 'category'])
            ->search($search)
            ->orderByAverageRating()
            ->paginate($limit);
            
        // Calculate average ratings and voter counts
        foreach ($books as $book) {
            $book->average_rating = number_format($book->getAverageRatingAttribute(), 2);
            $book->voter_count = $book->getVoterCountAttribute();
        }

        $listSizes = [10, 20, 30, 40, 50, 60, 70, 80, 90, 100];
        
        return view('books.index', compact('books', 'search', 'limit', 'listSizes'));
    }
    
    public function show($id)
    {
        $book = Book::with(['author', 'category', 'ratings'])->findOrFail($id);
        $book->average_rating = $book->getAverageRatingAttribute();
        $book->voter_count = $book->getVoterCountAttribute();
        
        return view('books.detail.show', compact('book'));
    }
}
