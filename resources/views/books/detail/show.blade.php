@extends('layouts.app')

@section('title', $book->name)

@section('content')
    <div class="card">
        <div class="card-header">
            <h1 class="card-title">Book Details</h1>
            <p>Explore more about this book and its ratings</p>
        </div>

        <div class="card-body">
            <div class="book-detail">
                <div class="book-cover">
                    <i class="fas fa-book"></i>
                </div>

                <div class="book-info">
                    <h1>{{ $book->name }}</h1>

                    <div class="book-meta">
                        <div class="book-meta-item">
                            <i class="fas fa-user-edit"></i>
                            <span>{{ $book->author->name }}</span>
                        </div>
                        <div class="book-meta-item">
                            <i class="fas fa-tag"></i>
                            <span class="badge badge-primary">{{ $book->category->name }}</span>
                        </div>
                        <div class="book-meta-item">
                            <i class="fas fa-star"></i>
                            <span>{{ number_format($book->average_rating, 2) }}</span>
                        </div>
                        <div class="book-meta-item">
                            <i class="fas fa-users"></i>
                            <span>{{ number_format($book->voter_count) }} votes</span>
                        </div>
                    </div>

                    <div class="book-description">
                        <h3>About This Book</h3>
                        <p>{{ $book->description ?? 'No description available for this book.' }}</p>
                    </div>

                    <div class="rating-summary">
                        <h3>Rating Distribution</h3>
                        <div class="rating-bars">
                            @for ($i = 10; $i >= 1; $i--)
                                @php
                                    $count = $book->ratings->where('value', $i)->count();
                                    $percentage = $book->voter_count > 0 ? ($count / $book->voter_count) * 100 : 0;
                                @endphp
                                <div class="rating-bar-item">
                                    <div class="rating-label">{{ $i }}</div>
                                    <div class="rating-bar">
                                        <div class="rating-bar-fill" style="width: {{ $percentage }}%;"></div>
                                    </div>
                                    <div class="rating-count">{{ $count }}</div>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="book-actions">
                        <a href="{{ route('ratings.create') }}" class="btn btn-primary">
                            <i class="fas fa-star"></i> Rate This Book
                        </a>
                        <a href="{{ route('books.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Books
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
