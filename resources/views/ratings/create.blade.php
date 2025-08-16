@extends('layouts.app')

@section('title', 'Rate a Book')

@section('content')
    <div class="card">
        <div class="card-header">
            <h1 class="card-title">Rate a Book</h1>
            <p>Share your thoughts and help others find great books</p>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success" style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius); margin-bottom: 1.5rem; border-left: 4px solid #10b981;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            
            @if ($errors->any())
                <div class="alert alert-danger" style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: var(--radius); margin-bottom: 1.5rem; border-left: 4px solid #ef4444;">
                    <ul style="list-style-type: none; padding-left: 0;">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ratings.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="author_id">
                        <i class="fas fa-user-edit"></i> Book Author
                    </label>
                    <select class="form-control" name="author_id" id="author_id" required>
                        <option value="">-- Select an Author --</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}">{{ $author->name }}</option>
                        @endforeach
                    </select>
                    <small style="display: block; margin-top: 0.5rem; color: var(--text-light);">
                        <i class="fas fa-info-circle"></i> Select the author of the book you want to rate
                    </small>
                </div>

                <div class="form-group">
                    <label for="book_id">
                        <i class="fas fa-book"></i> Book Title
                    </label>
                    <select class="form-control" name="book_id" id="book_id" disabled required>
                        <option value="">-- Select a Book --</option>
                    </select>
                    <small style="display: block; margin-top: 0.5rem; color: var(--text-light);" id="book-info">
                        <i class="fas fa-info-circle"></i> First select an author to see their books
                    </small>
                </div>

                <div class="form-group">
                    <label for="rating">
                        <i class="fas fa-star"></i> Your Rating
                    </label>
                    <div class="rating-selector" style="display: flex; align-items: center; gap: 1rem;">
                        <select class="form-control" name="rating" id="rating" style="max-width: 200px;" required>
                            <option value="">-- Select Rating --</option>
                            @foreach($ratings as $rating)
                                <option value="{{ $rating }}">{{ $rating }}</option>
                            @endforeach
                        </select>
                        <div class="rating-stars" style="font-size: 1.5rem; color: var(--accent);">
                            <!-- Stars will be filled via JavaScript -->
                            <i class="far fa-star" data-rating="1"></i>
                            <i class="far fa-star" data-rating="2"></i>
                            <i class="far fa-star" data-rating="3"></i>
                            <i class="far fa-star" data-rating="4"></i>
                            <i class="far fa-star" data-rating="5"></i>
                            <i class="far fa-star" data-rating="6"></i>
                            <i class="far fa-star" data-rating="7"></i>
                            <i class="far fa-star" data-rating="8"></i>
                            <i class="far fa-star" data-rating="9"></i>
                            <i class="far fa-star" data-rating="10"></i>
                        </div>
                    </div>
                    <small style="display: block; margin-top: 0.5rem; color: var(--text-light);">
                        <i class="fas fa-info-circle"></i> Rate the book from 1 (poor) to 10 (excellent)
                    </small>
                </div>

                <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit Rating
                    </button>
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Books
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Handle author selection
        $('#author_id').change(function() {
            const authorId = $(this).val();
            const bookSelect = $('#book_id');
            const bookInfo = $('#book-info');
            
            if (authorId) {
                // Enable the book dropdown
                bookSelect.prop('disabled', false);
                
                // Show loading message
                bookSelect.html('<option value="">Loading books...</option>');
                bookInfo.html('<i class="fas fa-spinner fa-spin"></i> Loading books by this author...');
                
                // Fetch books for this author
                $.ajax({
                    url: "{{ route('ratings.getBooks') }}",
                    type: "GET",
                    data: { author_id: authorId },
                    success: function(data) {
                        let options = '<option value="">-- Select a Book --</option>';
                        
                        if (data.length > 0) {
                            $.each(data, function(key, book) {
                                options += '<option value="' + book.id + '">' + book.name + '</option>';
                            });
                            bookInfo.html('<i class="fas fa-check-circle"></i> ' + data.length + ' books found for this author');
                        } else {
                            options += '<option value="">No books found</option>';
                            bookInfo.html('<i class="fas fa-exclamation-circle"></i> No books found for this author');
                        }
                        
                        bookSelect.html(options);
                    },
                    error: function() {
                        bookSelect.html('<option value="">Error loading books</option>');
                        bookInfo.html('<i class="fas fa-exclamation-triangle"></i> Error loading books. Please try again.');
                    }
                });
            } else {
                bookSelect.prop('disabled', true);
                bookSelect.html('<option value="">-- Select a Book --</option>');
                bookInfo.html('<i class="fas fa-info-circle"></i> First select an author to see their books');
            }
        });

        // Interactive rating stars
        $('#rating').change(function() {
            updateStars($(this).val());
        });

        $('.rating-stars i').hover(
            function() {
                const rating = $(this).data('rating');
                updateStars(rating, true);
            },
            function() {
                const currentRating = $('#rating').val() || 0;
                updateStars(currentRating);
            }
        );

        $('.rating-stars i').click(function() {
            const rating = $(this).data('rating');
            $('#rating').val(rating).trigger('change');
        });

        function updateStars(rating, isHover = false) {
            $('.rating-stars i').each(function(index) {
                const starRating = $(this).data('rating');
                if (starRating <= rating) {
                    $(this).removeClass('far').addClass('fas');
                    if (isHover) {
                        $(this).addClass('pulse');
                    } else {
                        $(this).removeClass('pulse');
                    }
                } else {
                    $(this).removeClass('fas pulse').addClass('far');
                }
            });
        }
    });
</script>
@endsection
