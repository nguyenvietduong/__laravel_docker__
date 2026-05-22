{{-- resources/views/layouts/auth.blade.php --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">

<div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

    {{-- Logo / App name --}}
    <h1 class="text-2xl font-bold text-center text-gray-800 mb-2">
        {{ config('app.name') }}
    </h1>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('warning'))
        <div class="mb-4 p-3 bg-yellow-100 text-yellow-700 rounded-lg text-sm">
            {{ session('warning') }}
        </div>
    @endif

    @yield('content')
</div>

</body>
</html>