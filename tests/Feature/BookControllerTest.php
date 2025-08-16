<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use App\Models\Rating;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_method_displays_books(): void
    {
        // Arrange
        $books = Book::factory()->count(3)->create();

        // Act
        $response = $this->get('/books');

        // Assert
        $response->assertStatus(200);
        
        foreach ($books as $book) {
            $response->assertSee($book->title);
        }
    }

    public function test_show_method_displays_book_details(): void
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
        $response->assertSee($book->description);
        $response->assertSee($author->name);
        $response->assertSee($category->name);
        $response->assertViewIs('books.detail.show');
        $response->assertViewHas('book', $book);
    }
    
    public function test_show_method_handles_books_with_no_ratings(): void
    {
        // Arrange
        $author = Author::factory()->create();
        $category = Category::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'category_id' => $category->id,
        ]);

        // Act
        $response = $this->get("/books/{$book->id}");

        // Assert
        $response->assertStatus(200);
        $response->assertSee('No ratings yet');
    }
    
    public function test_show_method_returns_404_for_nonexistent_books(): void
    {
        // Act
        $response = $this->get("/books/999");

        // Assert
        $response->assertStatus(404);
    }
}
