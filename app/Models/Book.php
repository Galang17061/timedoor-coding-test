<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'author_id', 'category_id', 'description'];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function getAverageRatingAttribute()
    {
        return $this->ratings()->avg('value') ?? 0;
    }

    public function getVoterCountAttribute()
    {
        return $this->ratings()->count();
    }

    // Custom scope for filtering by search term
    public function scopeSearch($query, $term)
    {
        if ($term) {
            return $query->where('name', 'LIKE', "%{$term}%")
                ->orWhereHas('author', function (Builder $query) use ($term) {
                    $query->where('name', 'LIKE', "%{$term}%");
                });
        }
        
        return $query;
    }

    // Custom scope for ordering by average rating
    public function scopeOrderByAverageRating($query, $direction = 'desc')
    {
        return $query->leftJoin('ratings', 'books.id', '=', 'ratings.book_id')
            ->select('books.*')
            ->selectRaw('IFNULL(AVG(ratings.value), 0) as avg_rating')
            ->groupBy('books.id')
            ->orderBy('avg_rating', $direction);
    }
}
