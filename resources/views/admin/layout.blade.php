<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee House — Панель управления</title>
    <script src="https://tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen">
    <nav class="bg-stone-900 text-amber-50 px-6 py-4 flex justify-between items-center shadow">
        <div class="flex items-center space-x-6">
            <span class="font-bold text-lg tracking-wide text-amber-400">COFFEE HOUSE ADMIN</span>
            <a href="{{ route('admin.orders.index') }}" class="hover:text-amber-300 {{ request()->routeIs('admin.orders.*') ? 'underline text-amber-300' : '' }}">Заказы</a>
            <a href="{{ route('admin.stocks.index') }}" class="hover:text-amber-300 {{ request()->routeIs('admin.stocks.*') ? 'underline text-amber-300' : '' }}">Стоп-листы</a>
            <a href="{{ route('admin.reviews.index') }}" class="hover:text-amber-300 {{ request()->routeIs('admin.reviews.*') ? 'underline text-amber-300' : '' }}">Отзывы</a>
        </div>
        <div class="flex items-center space-x-4 text-sm">
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role->label() }})</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="bg-stone-700 hover:bg-stone-600 px-3 py-1 rounded">Выйти</button>
            </form>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6">
        @if(session('success'))
            <div class="mb-4 bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
