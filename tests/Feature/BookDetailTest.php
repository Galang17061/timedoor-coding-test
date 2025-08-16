<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use App\Models\Rating;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_detail_page_loads(): void
    {
        // Arrange
        $author = Author::factory()->create();
        $category = Category::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'category_id' => $category->id,
            'description' => 'Test book description',
        ]);

        // Act
        $response = $this->get("/books/{$book->id}");

        // Assert
        $response->assertStatus(200);
        $response->assertSee($book->title);
        $response->assertSee('Test book description');
        $response->assertSee($author->name);
        $response->assertSee($category->name);
    }

    public function test_book_detail_shows_rating_distribution(): void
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
            'rating' => 5,
        ]);

        Rating::factory()->count(2)->create([
            'book_id' => $book->id,
            'rating' => 4,
        ]);

        Rating::factory()->count(1)->create([
            'book_id' => $book->id,
            'rating' => 3,
        ]);

        // Act
        $response = $this->get("/books/{$book->id}");

        // Assert
        $response->assertSee('Rating Distribution');
        
        $response->assertSee('3'); // 3 ratings of 5 stars
        $response->assertSee('2'); // 2 ratings of 4 stars
        $response->assertSee('1'); // 1 rating of 3 stars
    }
    
    public function test_book_detail_shows_average_rating(): void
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

        $expectedAverage = 4;

        // Act
        $response = $this->get("/books/{$book->id}");

        // Assert
        $response->assertSee('Average Rating');
        $response->assertSee((string)$expectedAverage);
    }
}
