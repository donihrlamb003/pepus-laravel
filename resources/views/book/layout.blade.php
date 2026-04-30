<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pepus - Web Perpustakaan')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-color: #f8f9fc;
            --card-bg: #ffffff;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --primary-color: #172a39;
            --primary-hover: #1f3a52;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-dark);
            font-size: 1.1rem; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar Elegant */
        .navbar-custom {
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 1.2rem 0;
        }
        
        .navbar-brand {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark) !important;
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: -0.5px;
        }
        
        .navbar-brand i {
            color: var(--primary-color);
            font-size: 2.2rem;
        }

        /* Elegant Buttons */
        .btn-primary-custom {
            background-color: var(--primary-color);
            color: #ffffff;
            border: none;
            transition: all 0.2s ease;
            font-weight: 500;
            padding: 0.6rem 1.5rem;
            font-size: 1.1rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.2);
        }
        
        .btn-primary-custom:hover {
            background-color: var(--primary-hover);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 8px -1px rgba(59, 130, 246, 0.3);
        }

        .btn-outline-custom {
            background-color: transparent;
            color: var(--text-dark);
            border: 1px solid var(--border-color);
            transition: all 0.2s ease;
            font-weight: 500;
            padding: 0.6rem 1.5rem;
            font-size: 1.1rem;
            border-radius: 8px;
        }

        .btn-outline-custom:hover {
            background-color: #f1f5f9;
            color: var(--text-dark);
        }

        /* Custom Cards */
        .card-custom {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.03);
        }

        /* Forms */
        .form-control, .form-select {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: var(--text-dark);
            font-size: 1.1rem;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            transition: border-color 0.2s;
        }

        .form-control:focus, .form-select:focus {
            background-color: #ffffff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            color: var(--text-dark);
        }
        
        .form-label {
            color: var(--text-dark);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        ::placeholder {
            color: #94a3b8 !important;
        }

        /* Table Elegant */
        .table {
            color: var(--text-dark);
            font-size: 1.1rem;
            vertical-align: middle;
        }
        
        .table th {
            color: var(--text-muted);
            font-weight: 600;
            border-bottom: 2px solid var(--border-color);
            background-color: #f8fafc;
            padding: 1rem 1.2rem;
            text-transform: uppercase;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
        }
        
        .table td {
            border-bottom: 1px solid var(--border-color);
            padding: 1.2rem;
        }

        .table tbody tr {
            transition: background-color 0.15s ease;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Text colors */
        .text-primary-custom { color: var(--primary-color); }
        .text-dark-custom { color: var(--text-dark); }
        .text-muted-custom { color: var(--text-muted); }

        footer {
            border-top: 1px solid var(--border-color);
            background-color: var(--card-bg);
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container d-flex justify-content-center">
            <!-- Navbar hanya berisi Judul + Icon -->
            <a class="navbar-brand m-0" href="{{ route('book.index') }}">
                <i class="fas fa-book-open"></i>
                PEPUS
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container flex-grow-1 py-5">
        @if(session('Pesan'))
        <div class="alert alert-success bg-white border border-success text-success d-flex align-items-center shadow-sm mb-4 rounded-3 p-3" role="alert">
            <i class="fas fa-check-circle me-3 fs-4"></i>
            <div class="fs-5 fw-medium">
                {{ session('Pesan') }}
            </div>
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-4 mt-auto text-center">
        <div class="container text-muted-custom fs-6">
            &copy; {{ date('Y') }} Pepus - By Doni Herlambang.
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
