<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-gray-100">
<div class="flex">

    {{-- Sidebar --}}
    <aside class="w-64 bg-slate-900 text-white min-h-screen p-4">
        <div class="text-lg font-bold mb-6">Admin Panel</div>

        <nav class="space-y-2 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-slate-800">
                Dashboard
            </a>

            <a href="{{ route('admin.users') }}" class="block px-3 py-2 rounded hover:bg-slate-800">
                Users
            </a>
        </nav>
    </aside>




    {{-- Main content --}}
    <div class="flex-1">
        <header class="bg-white border-b p-4 flex justify-between items-center">
            <div class="font-semibold">@yield('header', 'Admin')</div>

            <div class="text-sm">
                {{ auth()->user()->name ?? '' }}
            </div>
        </header>

{{--        <main class="p-6">--}}
{{--            @yield('content')--}}
{{--        </main>--}}

        <main class="p-6">
            {{ $slot }}
        </main>

    </div>

</div>

@livewireScripts
</body>
</html>
