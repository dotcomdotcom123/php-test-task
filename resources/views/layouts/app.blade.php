<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Тестовое задание')</title>
    <style>
        body { font-family: sans-serif; max-width: 900px; margin: 0 auto; padding: 1rem; }
        h1 { margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 0.5rem; text-align: left; }
        th { background: #f5f5f5; }
        .success { color: green; }
        .failed { color: red; }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
