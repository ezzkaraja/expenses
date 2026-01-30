<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        /* ألوان هادئة ودافئة */
        :root {
            --bg-color: #fdf6f0;
            --text-color: #333;
            --card-bg: #fff;
            --primary-color: #6c5ce7; /* أزرق هادئ */
            --secondary-color: #ffeaa7; /* أصفر فاتح */
            --success-color: #00b894;
            --danger-color: #d63031;
            --warning-color: #fdcb6e;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: all 0.3s ease;
        }

        /* Dark Mode */
        body.dark-mode {
            --bg-color: #121212;
            --text-color: #f5f5f5;
            --card-bg: #1e1e1e;
            --primary-color: #a29bfe;
            --secondary-color: #ffeaa7;
            --success-color: #00b894;
            --danger-color: #e17055;
            --warning-color: #fdcb6e;
        }

        .navbar {
            background-color: var(--primary-color) !important;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-secondary { background-color: var(--secondary-color); border-color: var(--secondary-color); }
        .btn-success { background-color: var(--success-color); border-color: var(--success-color); }
        .btn-danger { background-color: var(--danger-color); border-color: var(--danger-color); }
        .btn-warning { background-color: var(--warning-color); border-color: var(--warning-color); }

        .btn { color: #fff; }
        .btn-secondary { color: #333; }

        table th, table td {
            text-align: center;
            vertical-align: middle;
        }

        table tbody tr:hover {
            background-color: rgba(108,92,231,0.1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Expense Tracker</a>

        <div class="d-flex gap-2 align-items-center">
           
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm">تسجيل خروج</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @if(session('error'))
        <div class="alert alert-danger text-center mx-auto w-75">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success text-center mx-auto w-75">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</div>



</body>
</html>
