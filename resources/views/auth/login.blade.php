<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | BengkelCaurz</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        border: 'hsl(var(--border))',
                        input: 'hsl(var(--input))',
                        ring: 'hsl(var(--ring))',
                        background: 'hsl(var(--background))',
                        foreground: 'hsl(var(--foreground))',
                        primary: {
                            DEFAULT: 'hsl(var(--primary))',
                            foreground: 'hsl(var(--primary-foreground))',
                        },
                        secondary: {
                            DEFAULT: 'hsl(var(--secondary))',
                            foreground: 'hsl(var(--secondary-foreground))',
                        },
                        destructive: {
                            DEFAULT: 'hsl(var(--destructive))',
                            foreground: 'hsl(var(--destructive-foreground))',
                        },
                        muted: {
                            DEFAULT: 'hsl(var(--muted))',
                            foreground: 'hsl(var(--muted-foreground))',
                        },
                        accent: {
                            DEFAULT: 'hsl(var(--accent))',
                            foreground: 'hsl(var(--accent-foreground))',
                        },
                        card: {
                            DEFAULT: 'hsl(var(--card))',
                            foreground: 'hsl(var(--card-foreground))',
                        },
                    },
                    borderRadius: {
                        lg: 'var(--radius)',
                        md: 'calc(var(--radius) - 2px)',
                        sm: 'calc(var(--radius) - 4px)',
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <link rel="stylesheet" href="{{ asset('css/shadcn-theme.css') }}">
</head>
<body class="bg-background text-foreground min-h-[100dvh] flex flex-col justify-center p-4 font-sans">
    <main class="w-full max-w-md mx-auto">
        <div class="flex flex-col items-center text-center mb-6">
            <div class="w-11 h-11 rounded-lg bg-primary text-primary-foreground flex items-center justify-center shadow-sm mb-3">
                <i data-lucide="wrench" class="w-5 h-5" aria-hidden="true"></i>
            </div>
            <h1 class="text-xl font-bold tracking-tight">BengkelCaurz</h1>
            <p class="text-sm text-muted-foreground mt-1">Masuk sebagai pelanggan, staf, atau pemilik bengkel</p>
        </div>

        <div class="rounded-lg border border-border bg-card text-card-foreground shadow-sm p-6">
            @if($errors->any())
                <div role="alert" class="mb-4 flex items-center gap-2 p-3 rounded-md border border-destructive/30 bg-destructive/5 text-destructive text-sm">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form id="login-form" method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-medium">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block text-sm font-medium">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Masukkan password"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>

                <label for="remember" class="min-h-11 flex items-center gap-2 text-sm text-muted-foreground select-none">
                    <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded border-input accent-[#107935]">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" data-loading-text="Memeriksa akun..."
                    class="w-full h-11 inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 text-sm font-medium transition-colors shadow-sm">
                    Masuk ke Akun
                </button>
            </form>

            <div class="mt-4 pt-4 border-t border-border text-center text-sm text-muted-foreground">
                Pelanggan baru?
                <a href="{{ route('register') }}" class="inline-flex items-center min-h-9 px-1 font-medium text-primary hover:underline">
                    Daftar Akun Pelanggan
                </a>
            </div>

            <div class="mt-4 pt-4 border-t border-border text-xs text-muted-foreground space-y-1.5">
                <p class="font-medium text-foreground">Akun Demo</p>
                <p>Pemilik: <code class="bg-muted px-1.5 py-0.5 rounded text-foreground">pemilik@bengkelcaurz.test</code></p>
                <p>Staf: <code class="bg-muted px-1.5 py-0.5 rounded text-foreground">staf@bengkelcaurz.test</code></p>
                <p>Pelanggan: <code class="bg-muted px-1.5 py-0.5 rounded text-foreground">pelanggan@bengkelcaurz.test</code></p>
                <p>Password semua akun: <code class="bg-muted px-1.5 py-0.5 rounded text-foreground">password</code></p>
            </div>
        </div>
    </main>

    <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
    <script>
        if (window.lucide) lucide.createIcons();
        document.getElementById('login-form').addEventListener('submit', function () {
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.setAttribute('aria-busy', 'true');
            btn.textContent = btn.dataset.loadingText;
        });
    </script>
</body>
</html>
