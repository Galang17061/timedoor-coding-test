<?php

namespace Tests\Unit;

use App\Models\Book;
use App\Models\Rating;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookModelTest extends TestCase
{
    use RefreshDatabase;

    
    public function test_book_has_description(): void
    {
        // Arrange
        $author = Author::factory()->create();
        $category = Category::factory()->create();
        $description = 'This is a test description for the book';
        
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'category_id' => $category->id,
            'description' => $description,
        ]);

        // Act
        $book = Book::find($book->id);

        // Assert
        $this->assertEquals($description, $book->description);
    }

    public function test_book_has_many_ratings(): void
    {
        // Arrange
        $author = Author::factory()->create();
        $category = Category::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'category_id' => $category->id,
        ]);

        Rating::factory()->count(3)->create([
            'book_id' => $book->id,
        ]);

        // Act
        $book = Book::find($book->id);

        // Assert
        $this->assertCount(3, $book->ratings);
        foreach ($book->ratings as $rating) {
            $this->assertInstanceOf(Rating::class, $rating);
        }
    }

    public function test_book_can_calculate_average_rating(): void
    {
        // Arrange
        $author = Author::factory()->create();
        $category = Category::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'category_id' => $category->id,
        ]);

        Rating::factory()->create([
            'book_id' => $book->id,
            'rating' => 5,
        ]);
        
        Rating::factory()->create([
            'book_id' => $book->id,
            'rating' => 3,
        ]);
        
        Rating::factory()->create([
            'book_id' => $book->id,
            'rating' => 4,
        ]);

        $expectedAverage = 4;

        // Act
        $averageRating = $book->ratings()->avg('rating');

        // Assert
        $this->assertEquals($expectedAverage, $averageRating);
    }
    
    public function test_book_can_get_rating_distribution(): void
    {
        // Arrange
        $author = Author::factory()->create();
        $category = Category::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'category_id' => $category->id,
        ]);

        Rating::factory()->count(2)->create([
            'book_id' => $book->id,
            'rating' => 5,
        ]);
        
        Rating::factory()->count(3)->create([
            'book_id' => $book->id,
            'rating' => 4,
        ]);
        
        Rating::factory()->create([
            'book_id' => $book->id,
            'rating' => 3,
        ]);

        // Act
        $distribution = $book->ratings()
            ->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->orderBy('rating', 'desc')
            ->get()
            ->pluck('count', 'rating')
            ->toArray();

        // Assert
        $this->assertEquals(2, $distribution[5]);
        $this->assertEquals(3, $distribution[4]);
        $this->assertEquals(1, $distribution[3]);
        $this->assertArrayNotHasKey(2, $distribution);
        $this->assertArrayNotHasKey(1, $distribution);
    }
}
