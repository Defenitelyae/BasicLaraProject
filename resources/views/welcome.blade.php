<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .btn-pink {
            background-color: #ff69b4; /* hot pink */
            border-color: #ff69b4;
            color: white;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-pink:hover {
            background-color: #e75480; /* deeper pink */
            border-color: #e75480;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="text-center mt-5">
        <a href="{{ route('tasks.index') }}" class="btn btn-pink btn-lg">
            Go to Task Manager
        </a>
    </div>
</body>
</html>
