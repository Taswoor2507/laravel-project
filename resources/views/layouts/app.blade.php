<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-400 min-h-screen p-6">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow ">
        @yield("content")
    </div>
</body>
</html>
