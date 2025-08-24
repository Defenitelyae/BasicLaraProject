<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #fde8f0; /* soft pastel pink background */
        }
        .btn-primary {
            background-color: #ff69b4; /* hot pink */
            border-color: #ff69b4;
        }
        .btn-success {
            background-color: #ff85a2; /* soft pinkish red */
            border-color: #ff85a2;
        }
        .btn-warning {
            background-color: #ffb6c1; /* light pink */
            border-color: #ffb6c1;
        }
        .btn-danger {
            background-color: #e75480; /* deep pink */
            border-color: #e75480;
        }
        .table th {
            background-color: #ffc0cb; /* baby pink for table headers */
        }
        h1, h2 {
            color: #e91e63; /* strong pink for headings */
          
        }
    </style>
</head>
<body class="container mt-4">
    <h1 class="mb-4 text-center rounded">Task Manager</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</body>
</html>
