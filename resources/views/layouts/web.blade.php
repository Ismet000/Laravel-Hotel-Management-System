<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-gray-50">
<header class="bg-white border-b">
    <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
        <a href="{{ url('/') }}" class="font-bold text-lg">Hotel</a>

        <nav class="text-sm space-x-4">
            <a href="{{ route('rooms.index') }}" class="hover:underline">Rooms</a>
            <a href="{{ route('login') }}" class="hover:underline">Staff Login</a>
        </nav>
    </div>
</header>

<main class="max-w-6xl mx-auto px-4 py-8">
    {{ $slot }}
</main>

<footer class="border-t bg-white mt-10">
    <div class="max-w-6xl mx-auto px-4 py-6 text-sm text-gray-500">
        © {{ date('Y') }} Hotel
    </div>
</footer>

@livewireScripts
</body>
</html>
