
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Task Manager | @yield('title', 'Dashboard')</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f4f6fa;
            font-family: 'Segoe UI', sans-serif;
            color: #1e293b;
        }

        .navbar {
            background: #14213d;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .btn {
            border-radius: 7px;
        }

        .badge {
            padding: 8px 12px;
        }

        .table td {
            vertical-align: middle;
        }

        .completed-title {
            text-decoration: line-through;
            color: #64748b;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand font-weight-bold"
           href="{{ route('tasks.index') }}">
            Task Manager
        </a>

        <span class="navbar-text text-light">
            Productivity Workspace
        </span>
    </div>
</nav>

<main class="container py-5">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                &times;
            </button>
        </div>
    @endif

    @yield('content')

</main>

<footer class="text-center text-muted py-4">
    Task Manager &copy; {{ date('Y') }}
</footer>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
