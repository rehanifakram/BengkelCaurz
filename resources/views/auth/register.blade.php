<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan | BengkelCaurz</title>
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
    <main class="w-full max-w-md mx-auto py-6">
        <div class="flex flex-col items-center text-center mb-6">
            <div class="w-11 h-11 rounded-lg bg-primary text-primary-foreground flex items-center justify-center shadow-sm mb-3">
                <i data-lucide="wrench" class="w-5 h-5" aria-hidden="true"></i>
            </div>
            <h1 class="text-xl font-bold tracking-tight">Daftar Akun Pelanggan</h1>
            <p class="text-sm text-muted-foreground mt-1">Booking jadwal servis dan pantau pengerjaan motor Anda</p>
        </div>

        <div class="rounded-lg border border-border bg-card text-card-foreground shadow-sm p-6">
            @if($errors->any())
                <div role="alert" class="mb-4 p-3 rounded-md border border-destructive/30 bg-destructive/5 text-destructive text-sm">
                    <div class="flex items-center gap-2 font-medium mb-1">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                        <span>Pendaftaran belum berhasil</span>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="register-form" method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="name" class="block text-sm font-medium">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama pemilik motor"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>

                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-medium">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>

                <div class="space-y-1.5">
                    <label for="phone" class="block text-sm font-medium">No. Telepon / WhatsApp</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                </div>

                <div class="space-y-1.5">
                    <label for="address" class="block text-sm font-medium">Alamat (Opsional)</label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}" placeholder="Kecamatan / Kota"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label for="password" class="block text-sm font-medium">Password</label>
                        <input type="password" id="password" name="password" minlength="6" required placeholder="Min. 6 karakter"
                            class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    </div>

                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block text-sm font-medium">Ulangi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" minlength="6" required placeholder="Ketik ulang"
                            class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    </div>
                </div>

                <button type="submit" data-loading-text="Membuat akun..."
                    class="w-full h-11 inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 text-sm font-medium transition-colors shadow-sm">
                    Buat Akun Pelanggan
                </button>
            </form>

            <div class="mt-4 pt-4 border-t border-border text-center text-sm text-muted-foreground">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="inline-flex items-center min-h-9 px-1 font-medium text-primary hover:underline">
                    Masuk di sini
                </a>
            </div>
        </div>
    </main>

    <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
    <script>
        if (window.lucide) lucide.createIcons();
        document.getElementById('register-form').addEventListener('submit', function () {
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.setAttribute('aria-busy', 'true');
            btn.textContent = btn.dataset.loadingText;
        });
    </script>
</body>
</html>
