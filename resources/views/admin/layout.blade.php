@php
    $nav = [
        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard'],
        ['route' => 'admin.enquiries.index', 'match' => 'admin.enquiries.*', 'label' => 'Enquiries', 'icon' => 'inbox'],
        ['route' => 'admin.countries.index', 'match' => 'admin.countries.*', 'label' => 'Countries', 'icon' => 'globe'],
        ['route' => 'admin.job-sectors.index', 'match' => 'admin.job-sectors.*', 'label' => 'Job Sectors', 'icon' => 'briefcase'],
        ['route' => 'admin.services.index', 'match' => 'admin.services.*', 'label' => 'Services', 'icon' => 'clipboard'],
        ['route' => 'admin.password.edit', 'match' => 'admin.password.*', 'label' => 'Change Password', 'icon' => 'key'],
    ];
    $newCount = \App\Models\Enquiry::where('status', 'new')->count();
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') · Bongo Overseas Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100">
<div class="min-h-screen lg:flex">

    {{-- ---------- Sidebar (desktop) ---------- --}}
    <aside class="hidden w-64 shrink-0 flex-col bg-navy text-white lg:flex">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
            <img src="{{ asset('images/bongo-overseas-logo-256.png') }}" alt="" class="h-11 w-11 rounded-full ring-1 ring-gold/40">
            <span class="leading-tight">
                <span class="block font-extrabold">Bongo Overseas</span>
                <span class="block text-xs font-semibold text-gold">Admin Panel</span>
            </span>
        </a>
        <nav class="flex-1 space-y-1 p-3" aria-label="Admin">
            @foreach ($nav as $item)
                @php($active = request()->routeIs($item['match']))
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ $active ? 'bg-gold text-navy shadow' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <x-admin.icon :name="$item['icon']" />
                    {{ $item['label'] }}
                    @if ($item['label'] === 'Enquiries' && $newCount)
                        <span class="ml-auto rounded-full {{ $active ? 'bg-navy text-white' : 'bg-gold text-navy' }} px-2 py-0.5 text-xs font-bold">{{ $newCount }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
        <div class="space-y-1 border-t border-white/10 p-3">
            <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-white">
                <x-admin.icon name="external" /> View website
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-left text-sm font-semibold text-white/80 hover:bg-white/10 hover:text-white">
                    <x-admin.icon name="logout" /> Log out
                </button>
            </form>
        </div>
    </aside>

    <div class="min-w-0 flex-1">
        {{-- ---------- Top bar (mobile nav + user) ---------- --}}
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="flex items-center justify-between gap-3 px-4 py-3 sm:px-6">
                <details class="relative lg:hidden">
                    <summary class="flex cursor-pointer list-none items-center gap-2 rounded-xl bg-navy px-3 py-2 text-sm font-semibold text-white">
                        <x-admin.icon name="menu" /> Menu
                    </summary>
                    <nav class="absolute left-0 mt-2 w-60 space-y-1 rounded-2xl bg-navy p-2 shadow-xl" aria-label="Admin mobile">
                        @foreach ($nav as $item)
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs($item['match']) ? 'bg-gold text-navy' : 'text-white/85 hover:bg-white/10' }}">
                                <x-admin.icon :name="$item['icon']" /> {{ $item['label'] }}
                            </a>
                        @endforeach
                        <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-white/85 hover:bg-white/10"><x-admin.icon name="external" /> View website</a>
                        <form method="POST" action="{{ route('admin.logout') }}">@csrf
                            <button class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-white/85 hover:bg-white/10"><x-admin.icon name="logout" /> Log out</button>
                        </form>
                    </nav>
                </details>
                <h1 class="truncate text-lg font-extrabold text-navy sm:text-xl">@yield('title', 'Dashboard')</h1>
                <div class="flex items-center gap-3">
                    <span class="hidden text-right text-xs leading-tight text-slate-500 sm:block">
                        Logged in as<br><span class="font-semibold text-navy">{{ auth()->user()->email }}</span>
                    </span>
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-gold font-bold text-navy">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl p-4 sm:p-6">
            @if (session('success'))
                <div role="status" class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    ✓ {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    Please fix the highlighted fields below.
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
