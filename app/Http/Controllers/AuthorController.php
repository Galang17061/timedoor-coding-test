<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class AuthorController extends BaseController
{
    public function topAuthors()
    {
        $authors = Author::withCount(['ratings as high_rating_count' => function ($query) {
            $query->where('value', '>', 5);
        }])
        ->withCount('ratings as total_votes')
        ->orderBy('high_rating_count', 'desc')
        ->take(10)
        ->get();
        
        return view('authors.top', compact('authors'));
    }
}
