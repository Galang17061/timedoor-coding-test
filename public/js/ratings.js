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
                url: ratingsGetBooksUrl,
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
