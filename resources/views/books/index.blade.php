@extends('layouts.app')

@section('title', 'Book List')

@section('content')
    <div class="card">
        <div class="card-header">
            <h1 class="card-title">List of Books</h1>
            <p>Find your next favorite read in our extensive collection</p>
        </div>

        <div class="card-body">
            <form action="{{ route('books.index') }}" method="GET">
                <div class="form-inline">
                    <div class="form-group">
                        <label for="limit">Results per page</label>
                        <select class="form-control" name="limit" id="limit" onchange="this.form.submit()">
                            @foreach($listSizes as $size)
                                <option value="{{ $size }}" {{ $limit == $size ? 'selected' : '' }}>{{ $size }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="search">Search books</label>
                        <div class="search-input">
                            <input class="form-control" type="text" name="search" id="search" value="{{ $search ?? '' }}" 
                                placeholder="Search by book title or author name">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>

                    <div class="form-group search-button">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="25%">Book Name</th>
                            <th width="20%">Category</th>
                            <th width="20%">Author</th>
                            <th width="15%">Rating</th>
                            <th width="15%">Voters</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $index => $book)
                            <tr>
                                <td>{{ $books->firstItem() + $index }}</td>
                                <td>
                                    <a href="{{ route('books.show', $book->id) }}" class="book-link">
                                        {{ $book->name }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge badge-primary">{{ $book->category->name }}</span>
                                </td>
                                <td>{{ $book->author->name }}</td>
                                <td>
                                    <div class="rating">
                                        <span class="stars">
                                            @php
                                                $rating = round($book->average_rating);
                                                for($i = 1; $i <= 5; $i++) {
                                                    if($i <= $rating / 2) {
                                                        echo '<i class="fas fa-star"></i>';
                                                    } elseif($i - 0.5 <= $rating / 2) {
                                                        echo '<i class="fas fa-star-half-alt"></i>';
                                                    } else {
                                                        echo '<i class="far fa-star"></i>';
                                                    }
                                                }
                                            @endphp
                                        </span>
                                        <span class="rating-value">{{ $book->average_rating }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-accent">{{ number_format($book->voter_count) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <i class="fas fa-book"></i>
                                    No books found matching your criteria
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $books->appends(['search' => $search, 'limit' => $limit])->links() }}
        </div>
    </div>
@endsection
