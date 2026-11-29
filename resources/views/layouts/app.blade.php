{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Aplikasi Saya')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body>
    @include('components.navbar')

    <div class="container">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>