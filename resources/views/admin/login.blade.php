<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Вход для персонала — Coffee House</title>
    <script src="https://tailwindcss.com"></script>
</head>

<body class="bg-stone-900 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h1 class="text-2xl font-bold text-stone-800 mb-6 text-center">Coffee House — Персонал</h1>
        @if ($errors->any())
            <div class="mb-4 bg-red-100 text-red-700 p-3 rounded text-sm">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="admin@coffee.local" required
                    class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Пароль</label>
                <input type="password" name="password" value="password" required
                    class="w-full border rounded-lg px-3 py-2">
            </div>
            <button type="submit"
                class="w-full bg-amber-700 hover:bg-amber-800 text-white font-semibold py-2 rounded-lg">Войти</button>
        </form>
    </div>
</body>

</html>
