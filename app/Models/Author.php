<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    public function ratings()
    {
        return $this->hasManyThrough(Rating::class, Book::class);
    }

    public function getVoterCountAttribute()
    {
        return $this->books()->withCount('ratings')->get()->sum('ratings_count');
    }

    public function getHighRatingVoterCountAttribute()
    {
        return $this->books()
            ->withCount(['ratings as high_rating_count' => function ($query) {
                $query->where('value', '>', 5);
            }])
            ->get()
            ->sum('high_rating_count');
    }
}
