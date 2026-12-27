<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', "Dr Mohamed Zannoud — Urologue à Nador | Cabinet d'urologie")</title>
    <meta name="description" content="@yield('meta_description', __('messages.hero.subtitle'))">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-slate-700 antialiased">
    <a href="{{ route('home') }}#accueil" class="sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-50 focus:rounded-xl focus:bg-brand-800 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        {{ __('messages.accessibility.skip') }}
    </a>

    <header class="sticky top-0 z-40 border-b border-brand-100 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-brand-800 text-white shadow-sm shadow-brand-900/20">
                    <x-icon name="stethoscope" class="size-6" />
                </span>
                <span class="leading-tight">
                    <span class="block text-sm font-extrabold text-brand-950 sm:text-base">Dr Mohamed Zannoud</span>
                    <span class="block text-xs font-medium text-brand-600">{{ __('messages.hero.card_role') }} · Nador</span>
                </span>
            </a>

            <nav class="hidden items-center gap-7 lg:flex" aria-label="{{ __('messages.nav.menu') }}">
                <a href="{{ route('home') }}#accueil" class="text-sm font-semibold text-slate-600 transition hover:text-brand-800">{{ __('messages.nav.home') }}</a>
                <a href="{{ route('home') }}#services" class="text-sm font-semibold text-slate-600 transition hover:text-brand-800">{{ __('messages.nav.services') }}</a>
                <a href="{{ route('home') }}#cabinet" class="text-sm font-semibold text-slate-600 transition hover:text-brand-800">{{ __('messages.nav.cabinet') }}</a>
                <a href="{{ route('home') }}#contact" class="text-sm font-semibold text-slate-600 transition hover:text-brand-800">{{ __('messages.nav.contact') }}</a>
                <a href="{{ route('appointments.track') }}" class="text-sm font-semibold transition {{ request()->routeIs('appointments.track') ? 'text-brand-800' : 'text-slate-600 hover:text-brand-800' }}">{{ __('messages.nav.track') }}</a>
                @if (session()->has('booked_appointment_id'))
                    <a href="{{ route('appointments.confirmation') }}" class="text-sm font-semibold transition {{ request()->routeIs('appointments.confirmation') ? 'text-brand-800' : 'text-slate-600 hover:text-brand-800' }}">{{ __('messages.nav.confirmation') }}</a>
                @endif
            </nav>

            <div class="flex items-center gap-3">
                <div class="flex items-center gap-1.5 text-sm font-semibold" aria-label="Langue">
                    <a href="{{ route('lang.switch', ['locale' => 'fr']) }}" class="{{ app()->getLocale() === 'fr' ? 'text-brand-800' : 'text-slate-400 hover:text-brand-700' }}" hreflang="fr" lang="fr">FR</a>
                    <span class="text-slate-300" aria-hidden="true">|</span>
                    <a href="{{ route('lang.switch', ['locale' => 'ar']) }}" class="{{ app()->getLocale() === 'ar' ? 'text-brand-800' : 'text-slate-400 hover:text-brand-700' }}" hreflang="ar" lang="ar">العربية</a>
                </div>

                <a href="{{ route('home') }}#rendez-vous" class="btn-primary btn-sm hidden sm:inline-flex">
                    <x-icon name="calendar" class="size-4" />
                    <span>{{ __('messages.hero.cta_booking') }}</span>
                </a>

                <button type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="{{ __('messages.nav.menu') }}" class="grid size-10 place-items-center rounded-xl border border-brand-100 text-brand-900 transition hover:bg-brand-50 lg:hidden">
                    <x-icon name="menu" class="size-5" />
                </button>
            </div>
        </div>

        <div id="mobile-menu" data-nav-menu class="hidden border-t border-brand-100 bg-white px-4 pt-3 pb-5 sm:px-6 lg:hidden">
            <nav class="flex flex-col gap-1">
                <a href="{{ route('home') }}#accueil" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-brand-50">{{ __('messages.nav.home') }}</a>
                <a href="{{ route('home') }}#services" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-brand-50">{{ __('messages.nav.services') }}</a>
                <a href="{{ route('home') }}#cabinet" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-brand-50">{{ __('messages.nav.cabinet') }}</a>
                <a href="{{ route('home') }}#contact" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-brand-50">{{ __('messages.nav.contact') }}</a>
                <a href="{{ route('appointments.track') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-brand-50">{{ __('messages.nav.track') }}</a>
                @if (session()->has('booked_appointment_id'))
                    <a href="{{ route('appointments.confirmation') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-brand-50">{{ __('messages.nav.confirmation') }}</a>
                @endif
                <a href="{{ route('home') }}#rendez-vous" class="btn-primary mt-2 w-full">
                    <x-icon name="calendar" class="size-4" />
                    <span>{{ __('messages.hero.cta_booking') }}</span>
                </a>
            </nav>
        </div>
    </header>

    @if (session('success'))
        <div class="pointer-events-none fixed inset-x-0 top-24 z-50 flex justify-center px-4">
            <div data-flash class="pointer-events-auto flex max-w-xl items-start gap-3 rounded-2xl bg-brand-900 px-5 py-3.5 text-sm font-medium text-white shadow-xl shadow-brand-950/20 transition-all duration-300">
                <x-icon name="check" class="mt-0.5 size-5 shrink-0 text-brand-300" />
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="bg-brand-950 text-brand-100">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="grid size-11 place-items-center rounded-2xl bg-brand-800 text-white">
                            <x-icon name="stethoscope" class="size-6" />
                        </span>
                        <span class="text-base font-extrabold text-white">Dr Mohamed Zannoud</span>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-brand-200">{{ __('messages.footer.tagline') }}</p>
                </div>

                <div>
                    <h2 class="text-sm font-bold tracking-wide text-white uppercase">{{ __('messages.footer.quick_links') }}</h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}#services" class="transition hover:text-white">{{ __('messages.nav.services') }}</a></li>
                        <li><a href="{{ route('home') }}#cabinet" class="transition hover:text-white">{{ __('messages.nav.cabinet') }}</a></li>
                        <li><a href="{{ route('home') }}#rendez-vous" class="transition hover:text-white">{{ __('messages.nav.booking') }}</a></li>
                        <li><a href="{{ route('home') }}#contact" class="transition hover:text-white">{{ __('messages.nav.contact') }}</a></li>
                        <li><a href="{{ route('appointments.track') }}" class="transition hover:text-white">{{ __('messages.nav.track') }}</a></li>
                        <li><a href="{{ route('login') }}" class="transition hover:text-white">{{ __('messages.footer.admin') }}</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-sm font-bold tracking-wide text-white uppercase">{{ __('messages.footer.contact_title') }}</h2>
                    <ul class="mt-4 space-y-3 text-sm">
                        <li class="flex gap-2.5">
                            <x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-brand-300" />
                            <span>{{ config('cabinet.address') }}</span>
                        </li>
                        <li class="flex gap-2.5">
                            <x-icon name="phone" class="mt-0.5 size-4 shrink-0 text-brand-300" />
                            <a href="tel:{{ config('cabinet.phone_tel') }}" class="transition hover:text-white" dir="ltr">{{ config('cabinet.phone') }}</a>
                        </li>
                        <li class="flex gap-2.5">
                            <x-icon name="whatsapp" class="mt-0.5 size-4 shrink-0 text-brand-300" />
                            <a href="https://wa.me/{{ \App\Support\MoroccanPhone::whatsappNumber(config('cabinet.phone_alt')) }}" target="_blank" rel="noopener" class="transition hover:text-white" dir="ltr">{{ config('cabinet.phone_alt') }}</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-sm font-bold tracking-wide text-white uppercase">{{ __('messages.footer.hours_title') }}</h2>
                    @php($cabinetSetting = \App\Models\CabinetSetting::current())
                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach (config('cabinet.days') as $day)
                            @php($hours = $cabinetSetting->hoursFor($day))
                            <li class="flex justify-between gap-3">
                                <span>{{ __('messages.contact.days.'.$day) }}</span>
                                @if ($hours)
                                    <span class="font-semibold text-white" dir="ltr">{{ $hours['open'] }} – {{ $hours['close'] }}</span>
                                @else
                                    <span class="font-semibold text-brand-300">{{ __('messages.contact.closed') }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col gap-2 border-t border-white/10 pt-6 text-xs text-brand-300 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ now()->year }} {{ config('cabinet.name') }}. {{ __('messages.footer.rights') }}</p>
                <p dir="ltr">{{ config('cabinet.address') }}</p>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/{{ config('cabinet.whatsapp') }}?text={{ rawurlencode(__('messages.whatsapp.greeting')) }}"
       target="_blank" rel="noopener"
       aria-label="{{ __('messages.whatsapp.floating') }}"
       title="{{ __('messages.whatsapp.floating') }}"
       class="fixed bottom-5 end-5 z-40 grid size-14 place-items-center rounded-full bg-[#25D366] text-white shadow-lg shadow-emerald-900/20 transition hover:scale-105 hover:bg-[#20bd5a] focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 focus-visible:ring-offset-2">
        <x-icon name="whatsapp" class="size-7" />
    </a>
    @include('partials.fx-layout')
</body>
</html>
