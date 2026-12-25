@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Tableau de bord</h1>
            <p class="mt-1 text-sm text-slate-500">Vue d’ensemble de l’activité du cabinet.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            @if ($stats['pending'] > 0)
                <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}"
                   class="inline-flex items-center gap-2 self-start rounded-full bg-amber-50 px-3.5 py-2 text-xs font-bold text-amber-700 ring-1 ring-amber-600/20 transition ring-inset hover:bg-amber-100">
                    <x-icon name="hourglass" class="size-4" />
                    {{ $stats['pending'] }} demande(s) en attente
                </a>
            @endif
            <a href="{{ route('admin.settings.edit') }}"
               class="inline-flex items-center gap-2 self-start rounded-full px-3.5 py-2 text-xs font-bold ring-1 transition ring-inset {{ $bookingEnabled ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 hover:bg-emerald-100' : 'bg-amber-50 text-amber-700 ring-amber-600/20 hover:bg-amber-100' }}">
                <span class="size-1.5 rounded-full bg-current"></span>
                {{ $bookingEnabled ? 'Réservations en ligne ouvertes' : 'Réservations en ligne fermées' }}
            </a>
        </div>
    </div>

    {{-- KPI cards --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold tracking-wide text-slate-500 uppercase">Demandes cette semaine</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['this_week'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $stats['total'] }} au total</p>
                </div>
                <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-medical-50 text-medical-700">
                    <x-icon name="calendar" class="size-5" />
                </span>
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold tracking-wide text-slate-500 uppercase">En attente</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['pending'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">À traiter</p>
                </div>
                <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-amber-50 text-amber-600">
                    <x-icon name="hourglass" class="size-5" />
                </span>
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold tracking-wide text-slate-500 uppercase">Acceptés</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['accepted'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $stats['refused'] }} refusé(s)</p>
                </div>
                <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-emerald-600">
                    <x-icon name="calendar-check" class="size-5" />
                </span>
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold tracking-wide text-slate-500 uppercase">Taux d’acceptation</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['acceptance_rate'] }}%</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $stats['total'] }} demande(s) reçue(s)</p>
                </div>
                <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-brand-100 text-brand-800">
                    <x-icon name="percent" class="size-5" />
                </span>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="card p-6 lg:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Tendance des demandes</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Demandes de rendez-vous reçues par période</p>
                </div>
                <div class="flex rounded-xl bg-slate-100 p-1 text-xs font-bold">
                    <button type="button" data-trend-range="week" class="rounded-lg bg-medical-700 px-3 py-1.5 text-white shadow-sm transition">7 jours</button>
                    <button type="button" data-trend-range="month" class="rounded-lg px-3 py-1.5 text-slate-600 transition hover:text-slate-900">30 jours</button>
                    <button type="button" data-trend-range="year" class="rounded-lg px-3 py-1.5 text-slate-600 transition hover:text-slate-900">12 mois</button>
                </div>
            </div>
            <div class="relative mt-6 h-72">
                <canvas id="trendChart" role="img" aria-label="Tendance des demandes de rendez-vous"></canvas>
            </div>
        </div>

        <div class="flex flex-col gap-6">
            <div class="card p-6">
                <h2 class="text-base font-bold text-slate-900">Répartition par statut</h2>
                <div class="relative mt-3 h-44">
                    <canvas id="statusChart" role="img" aria-label="Répartition des rendez-vous par statut"></canvas>
                </div>
            </div>
            <div class="card flex-1 p-6">
                <h2 class="text-base font-bold text-slate-900">Types de visite</h2>
                <div class="relative mt-3 h-40">
                    <canvas id="visitChart" role="img" aria-label="Répartition des rendez-vous par type de visite"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Today's accepted schedule --}}
    <div class="card mt-6 overflow-hidden">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Rendez-vous acceptés aujourd’hui</h2>
                <p class="mt-0.5 text-xs text-slate-500">{{ now()->locale('fr')->translatedFormat('l d F Y') }}</p>
            </div>
            <a href="{{ route('admin.appointments.index', ['status' => 'accepted']) }}"
               class="inline-flex items-center gap-1.5 self-start text-xs font-bold text-medical-700 transition hover:text-medical-500">
                <span>Toutes les demandes acceptées</span>
                <x-icon name="chevron-right" class="size-4 flip-rtl" />
            </a>
        </div>

        @if ($todayAppointments->isEmpty())
            <div class="px-5 py-14 text-center">
                <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                    <x-icon name="calendar-check" class="size-6" />
                </span>
                <p class="mt-3 text-sm font-bold text-slate-700">Aucun rendez-vous accepté aujourd’hui</p>
                <p class="mt-1 text-xs text-slate-500">Les rendez-vous confirmés pour la journée apparaîtront ici.</p>
                @if ($stats['pending'] > 0)
                    <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}" class="btn-primary btn-sm mt-5">
                        <x-icon name="hourglass" class="size-4" />
                        <span>Traiter les {{ $stats['pending'] }} demande(s) en attente</span>
                    </a>
                @endif
            </div>
        @else
            <ul class="divide-y divide-slate-100">
                @foreach ($todayAppointments as $appointment)
                    <li data-today-appointment class="flex flex-wrap items-center gap-4 p-5">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-medical-50 text-sm font-extrabold text-medical-700">
                            {{ mb_strtoupper(mb_substr($appointment->full_name, 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-bold text-slate-900">{{ $appointment->full_name }}</p>
                            <p class="text-xs text-slate-500" dir="ltr">{{ $appointment->phone }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="badge badge-accepted">{{ $appointment->preferred_period->label() }}</span>
                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold whitespace-nowrap text-slate-700">{{ $appointment->visit_type->label() }}</span>
                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold whitespace-nowrap text-slate-600">{{ $appointment->insurance->label() }}</span>
                        </div>
                        <a href="{{ $appointment->whatsappUrl() }}" target="_blank" rel="noopener"
                           title="Contacter le patient sur WhatsApp" aria-label="Contacter {{ $appointment->full_name }} sur WhatsApp"
                           class="grid size-9 shrink-0 place-items-center rounded-xl text-[#25D366] transition hover:bg-emerald-50">
                            <x-icon name="whatsapp" class="size-5" />
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        window.__dashboardCharts = {{ Js::from($chartData) }};
    </script>
@endpush
