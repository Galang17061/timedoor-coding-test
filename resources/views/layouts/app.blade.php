<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookstore - @yield('title')</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @yield('styles')
    @yield('scripts')
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <i class="fas fa-book-open"></i>
                    Timedoor Bookstore
                </div>
                <ul class="nav-links">
                    <li><a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.index') ? 'active' : '' }}">Book List</a></li>
                    <li><a href="{{ route('authors.top') }}" class="{{ request()->routeIs('authors.top') ? 'active' : '' }}">Top 10 Authors</a></li>
                    <li><a href="{{ route('ratings.create') }}" class="{{ request()->routeIs('ratings.create') ? 'active' : '' }}">Rate a Book</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="page-content">
        <div class="container">
            @yield('content')
        </div>
    </div>

    <!-- Main JavaScript -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
