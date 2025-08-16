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
    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --secondary: #7c3aed;
            --accent: #f59e0b;
            --text: #1e293b;
            --text-light: #64748b;
            --bg-light: #f8fafc;
            --bg-dark: #1e293b;
            --white: #ffffff;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --shadow: rgba(0, 0, 0, 0.1) 0px 4px 12px;
            --shadow-sm: rgba(0, 0, 0, 0.05) 0px 1px 3px;
            --radius: 8px;
            --radius-sm: 4px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--text);
            background-color: var(--bg-light);
            overflow-x: hidden;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Header and Navigation */
        .header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 1rem 0;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
            display: flex;
            align-items: center;
        }

        .logo i {
            margin-right: 10px;
            font-size: 1.8rem;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 1.5rem;
        }

        .nav-links a {
            color: var(--white);
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: var(--radius);
            transition: var(--transition);
            position: relative;
        }

        .nav-links a:hover {
            background-color: rgba(255, 255, 255, 0.15);
        }

        .nav-links a.active::after {
            content: '';
            position: absolute;
            left: 1rem;
            right: 1rem;
            bottom: -2px;
            height: 3px;
            background-color: var(--accent);
            border-radius: 3px;
        }

        /* Page content */
        .page-content {
            padding: 2rem 0;
            min-height: calc(100vh - 70px); /* Header height */
            animation: fadeIn 0.5s ease-in-out;
        }

        /* Cards */
        .card {
            background-color: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: rgba(0, 0, 0, 0.15) 0px 5px 15px;
        }

        .card-header {
            margin-bottom: 1rem;
            border-bottom: 1px solid var(--gray-200);
            padding-bottom: 1rem;
        }

        .card-title {
            color: var(--primary);
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .card-body {
            margin-bottom: 1rem;
        }

        /* Table styles */
        .table-container {
            overflow-x: auto;
            margin: 1rem 0;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 1.5rem;
        }

        th, td {
            padding: 1rem;
            text-align: left;
        }

        th {
            background-color: var(--gray-100);
            font-weight: 600;
            color: var(--primary-dark);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        thead tr {
            background-color: var(--gray-100);
        }

        tbody tr {
            transition: var(--transition);
            border-bottom: 1px solid var(--gray-200);
        }

        tbody tr:hover {
            background-color: var(--gray-100);
        }

        tbody tr:nth-child(even) {
            background-color: var(--gray-50);
        }

        tr:first-child th:first-child {
            border-top-left-radius: var(--radius);
        }
        
        tr:first-child th:last-child {
            border-top-right-radius: var(--radius);
        }

        tr:last-child td:first-child {
            border-bottom-left-radius: var(--radius);
        }

        tr:last-child td:last-child {
            border-bottom-right-radius: var(--radius);
        }

        /* Form styles */
        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text);
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--gray-300);
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }

        .form-inline {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
        }

        .form-inline .form-group {
            flex: 1;
            min-width: 200px;
            margin-bottom: 0;
        }

        .btn {
            display: inline-block;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            user-select: none;
            border: 1px solid transparent;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            cursor: pointer;
        }

        .btn-primary {
            color: var(--white);
            background-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .btn-secondary {
            color: var(--white);
            background-color: var(--secondary);
        }

        .btn-secondary:hover {
            background-color: #6d28d9;
        }

        .btn-accent {
            color: var(--white);
            background-color: var(--accent);
        }

        .btn-accent:hover {
            background-color: #d97706;
        }

        /* Rating stars */
        .rating {
            display: flex;
            align-items: center;
        }

        .stars {
            color: var(--accent);
        }

        .stars i {
            margin-right: 2px;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 50px;
        }

        .badge-primary {
            background-color: var(--primary);
            color: white;
        }

        .badge-accent {
            background-color: var(--accent);
            color: white;
        }

        /* Pagination */
        .pagination-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 2rem 0;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            list-style: none;
            padding: 0;
        }

        .pagination .page-link {
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 2.5rem;
            height: 2.5rem;
            padding: 0.5rem;
            border: 1px solid var(--gray-200);
            background-color: var(--white);
            color: var(--primary);
            border-radius: var(--radius-sm);
            transition: var(--transition);
            text-decoration: none;
            font-weight: 500;
        }

        .pagination .page-link:hover {
            background-color: var(--primary);
            color: var(--white);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        .pagination .page-link.active {
            background-color: var(--primary);
            color: var(--white);
            border-color: var(--primary);
            box-shadow: var(--shadow-sm);
        }
        
        .pagination .page-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }
        
        .pagination-info {
            margin-top: 1rem;
            text-align: center;
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .pagination-info .font-medium {
            color: var(--primary);
            font-weight: 600;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }

        .animate-delay-1 { animation-delay: 0.1s; }
        .animate-delay-2 { animation-delay: 0.2s; }
        .animate-delay-3 { animation-delay: 0.3s; }

        .pulse {
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-inline {
                flex-direction: column;
            }
            
            .form-inline .form-group {
                width: 100%;
                margin-bottom: 1rem;
            }
            
            .table-container {
                margin: 0 -1rem;
                width: calc(100% + 2rem);
            }
            
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }
            
            .nav-links {
                width: 100%;
                justify-content: center;
            }
            
            .nav-links li {
                margin: 0 0.5rem;
            }
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

    <script>
        // Animation on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Add fade-in class to elements
            const animatedElements = document.querySelectorAll('.card, .table-container, .form-group');
            animatedElements.forEach((el, index) => {
                el.classList.add('fade-in');
                el.style.opacity = '0';
                el.classList.add(`animate-delay-${(index % 3) + 1}`);
            });

            // Active page highlight
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-links a');
            navLinks.forEach(link => {
                if (currentPath.includes(link.getAttribute('href'))) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
