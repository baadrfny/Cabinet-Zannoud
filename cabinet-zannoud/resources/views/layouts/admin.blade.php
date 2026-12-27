<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tableau de bord') — Dr Mohamed Zannoud</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-50 focus:rounded-xl focus:bg-medical-700 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Aller au contenu
    </a>

    <div data-sidebar-overlay class="fixed inset-0 z-30 hidden bg-slate-900/50 lg:hidden"></div>

    <aside data-admin-sidebar class="admin-sidebar fixed inset-y-0 start-0 z-40 flex w-64 flex-col border-e border-slate-200 bg-white transition-transform duration-300">
        <div class="flex h-20 items-center gap-3 border-b border-slate-100 px-6">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-medical-700 text-white shadow-sm shadow-medical-900/20">
                <x-icon name="activity" class="size-5" />
            </span>
            <span class="leading-tight">
                <span class="block text-sm font-extrabold text-slate-900">Dr Mohamed Zannoud</span>
                <span class="block text-xs font-medium text-slate-500">Espace médecin</span>
            </span>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto p-4" aria-label="Navigation principale">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-medical-50 text-medical-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <x-icon name="dashboard" class="size-5" />
                <span>Tableau de bord</span>
            </a>
            <a href="{{ route('admin.appointments.index') }}"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.appointments.*') ? 'bg-medical-50 text-medical-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <x-icon name="calendar" class="size-5" />
                <span class="flex-1">Demandes de rendez-vous</span>
                @if (($pendingAppointmentsCount ?? 0) > 0)
                    <span class="inline-flex min-w-5 items-center justify-center rounded-full bg-amber-100 px-1.5 py-0.5 text-[11px] font-extrabold text-amber-700">{{ $pendingAppointmentsCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.settings.edit') }}"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.settings.*') ? 'bg-medical-50 text-medical-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <x-icon name="settings" class="size-5" />
                <span>Paramètres du cabinet</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                <x-icon name="external-link" class="size-5" />
                <span>Voir le site</span>
            </a>
        </nav>

        <div class="border-t border-slate-100 p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50">
                    <x-icon name="log-out" class="size-5" />
                    <span>Déconnexion</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:ps-64">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button type="button" data-sidebar-open aria-label="Ouvrir le menu" class="grid size-10 place-items-center rounded-xl border border-slate-200 text-slate-700 transition hover:bg-slate-100 lg:hidden">
                    <x-icon name="menu" class="size-5" />
                </button>
                <span class="text-sm font-bold text-slate-900">Cabinet d’urologie · Nador</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden text-xs font-medium text-slate-500 sm:block">{{ now()->locale('fr')->translatedFormat('l d F Y') }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100">
                        <x-icon name="log-out" class="size-4" />
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </header>

        <main id="admin-main" class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @yield('content')
        </main>
    </div>

    <div class="pointer-events-none fixed top-4 end-4 z-50 flex w-[min(24rem,calc(100vw-2rem))] flex-col gap-2">
        @if (session('success'))
            <div data-flash class="pointer-events-auto flex items-start gap-3 rounded-2xl bg-slate-900 px-4 py-3 text-sm font-medium text-white shadow-xl transition-all duration-300">
                <x-icon name="check" class="mt-0.5 size-5 shrink-0 text-emerald-400" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('whatsapp_url'))
            <div data-flash data-flash-delay="15000" class="pointer-events-auto flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 shadow-xl transition-all duration-300">
                <x-icon name="whatsapp" class="mt-0.5 size-5 shrink-0 text-emerald-600" />
                <div class="flex-1">
                    <p class="font-semibold">Message WhatsApp prêt pour le patient.</p>
                    <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1.5 font-bold text-emerald-700 underline decoration-emerald-400 underline-offset-2 hover:text-emerald-800">
                        Ouvrir WhatsApp
                        <x-icon name="external-link" class="size-3.5" />
                    </a>
                </div>
            </div>
        @endif
    </div>

    @stack('scripts')
</body>
</html>
