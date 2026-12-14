<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — BengkelCaurz</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900">BengkelCaurz</h1>
            <p class="text-sm text-slate-500 mt-1">Masuk untuk mengelola operasional bengkel</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 border border-red-300 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="remember" name="remember" class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                <label for="remember" class="ml-2 text-sm text-slate-600">Ingat saya</label>
            </div>

            <button type="submit" class="w-full py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold rounded-lg transition">
                Masuk
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-200 text-xs text-slate-500 space-y-1">
            <p class="font-semibold text-slate-700">Akun Demo:</p>
            <p>Pemilik: <code class="bg-slate-100 px-1 rounded">pemilik@bengkelcaurz.test</code> / <code class="bg-slate-100 px-1 rounded">password</code></p>
            <p>Staf: <code class="bg-slate-100 px-1 rounded">staf@bengkelcaurz.test</code> / <code class="bg-slate-100 px-1 rounded">password</code></p>
        </div>
    </div>
</body>
</html>
