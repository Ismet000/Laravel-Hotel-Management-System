<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('app.admin_panel'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-gray-100">
<div class="flex">


    <aside class="w-64 min-h-screen bg-slate-900 text-white p-4">
        <div class="text-lg font-bold mb-6">{{ __('app.admin_panel') }}</div>

        <nav class="space-y-2 text-sm">
            <a class="block px-3 py-2 rounded hover:bg-slate-800" href="/admin">
                {{ __('app.dashboard') }}
            </a>

            @can('manage products')
                <a class="block px-3 py-2 rounded hover:bg-slate-800" href="/admin/products">
                    {{ __('app.products') }}
                </a>
            @endcan

            @can('manage users')
                <a class="block px-3 py-2 rounded hover:bg-slate-800" href="/admin/users">
                    {{ __('app.users') }}
                </a>
            @endcan

            @can('manage rooms')
                <a href="{{ route('admin.rooms') }}" class="block px-3 py-2 rounded hover:bg-slate-800">
                    {{ __('app.rooms') }}
                </a>
            @endcan

            @can('manage reservations')
                <a href="{{ route('admin.reservations') }}" class="block px-3 py-2 rounded hover:bg-slate-800">
                    {{ __('app.reservations') }}
                </a>
            @endcan

            @can('view availability')
                <a href="{{ route('admin.availability') }}" class="block px-3 py-2 rounded hover:bg-slate-800">
                    {{ __('app.availability') }}
                </a>
            @endcan
        </nav>
    </aside>

    <div class="flex-1">
        <header class="bg-white border-b px-6 py-4 flex justify-between items-center">
            <div class="font-semibold text-lg">
                @yield('header', __('app.dashboard'))
            </div>

            <div class="flex items-center gap-4 text-sm">

                {{-- Language switcher --}}
                <form method="POST" action="{{ route('language.switch') }}">
                    @csrf
                    <select
                        name="locale"
                        onchange="this.form.submit()"
                        class="border border-gray-300 rounded-md px-3 py-2 bg-white text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-slate-400"
                    >
                        <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>
                            {{ __('app.english') }}
                        </option>
                        <option value="sq" {{ app()->getLocale() === 'sq' ? 'selected' : '' }}>
                            {{ __('app.albanian') }}
                        </option>
                    </select>
                </form>

                <span class="text-gray-700">
                    {{ auth()->user()->name ?? '' }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-slate-700 hover:text-slate-900 underline">
                        {{ __('app.logout') }}
                    </button>
                </form>
            </div>
        </header>

        <main class="p-6">
            {{ $slot }}
        </main>
    </div>

</div>

@livewireScripts
</body>
</html>
