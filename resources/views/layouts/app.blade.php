<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý nhà hàng</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
<div class="container mx-auto px-4 py-6">
    <nav class="mb-6">
        <a href="{{ route('menu-items.index') }}">Món ăn</a>
    </nav>
    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4">{{ session('success') }}</div>
    @endif
    @yield('content')
</div>
</body>
</html>


