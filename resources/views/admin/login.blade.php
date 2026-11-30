<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin login · Bongo Overseas</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
</head>
<body class="bg-navy">
<main class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-12">
    <span class="pointer-events-none absolute -left-32 -top-32 h-96 w-96 rounded-full bg-royal/40 blur-3xl"></span>
    <span class="pointer-events-none absolute -bottom-32 -right-20 h-96 w-96 rounded-full bg-gold/20 blur-3xl"></span>

    <div class="relative w-full max-w-md">
        <div class="mb-8 text-center text-white">
            <img src="{{ asset('images/bongo-overseas-logo-256.png') }}" alt="Bongo Overseas logo" class="mx-auto h-20 w-20 rounded-full shadow-[0_0_30px_rgba(244,169,0,0.35)] ring-1 ring-gold/40">
            <h1 class="mt-4 text-2xl font-extrabold">Bongo Overseas</h1>
            <p class="text-sm font-semibold text-gold">Admin Panel</p>
        </div>

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="rounded-3xl bg-white p-7 shadow-2xl sm:p-8">
            @csrf
            <h2 class="text-xl font-bold text-navy">Sign in</h2>
            <p class="mt-1 text-sm text-slate-500">Enter your admin email and password.</p>

            @if (session('status'))
                <div class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('status') }}</div>
            @endif

            <div class="mt-6 space-y-4">
                <x-admin.input label="Email" name="email" type="email" autocomplete="username" required autofocus />
                <div>
                    <label for="f_password" class="mb-1.5 block text-sm font-semibold text-navy">Password <span class="text-red-500">*</span></label>
                    <input id="f_password" name="password" type="password" autocomplete="current-password" required
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-navy shadow-sm focus:border-royal focus:outline-none focus:ring-2 focus:ring-royal/20">
                    @error('password')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded accent-navy"> Keep me signed in
                </label>
            </div>

            <button class="mt-6 w-full rounded-full bg-gradient-to-r from-[#F4A900] via-[#FFC233] to-[#E39A00] py-3 text-base font-bold text-navy shadow-lg transition hover:-translate-y-0.5">
                Sign in
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-white/60">
            <a href="{{ url('/') }}" class="hover:text-white">← Back to website</a>
        </p>
    </div>
</main>
</body>
</html>
