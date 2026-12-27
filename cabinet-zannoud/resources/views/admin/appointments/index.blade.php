@extends('layouts.admin')

@section('title', 'Demandes de rendez-vous')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Demandes de rendez-vous</h1>
            <p class="mt-1 text-sm text-slate-500">Consultez les demandes, acceptez ou refusez les créneaux et confirmez par WhatsApp.</p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
            <div class="flex flex-wrap items-center gap-2">
                <a href="#pending-requests"
                   class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3.5 py-2 text-xs font-bold text-amber-700 ring-1 ring-amber-600/20 transition ring-inset hover:bg-amber-100">
                    <x-icon name="hourglass" class="size-4" />
                    {{ $counts['pending'] }} en attente
                </a>
                <a href="#accepted-requests"
                   class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3.5 py-2 text-xs font-bold text-emerald-700 ring-1 ring-emerald-600/20 transition ring-inset hover:bg-emerald-100">
                    <x-icon name="calendar-check" class="size-4" />
                    {{ $counts['accepted'] }} acceptée(s)
                </a>
                <a href="#refused-requests"
                   class="inline-flex items-center gap-2 rounded-full bg-rose-50 px-3.5 py-2 text-xs font-bold text-rose-700 ring-1 ring-rose-600/20 transition ring-inset hover:bg-rose-100">
                    <x-icon name="x" class="size-4" />
                    {{ $counts['refused'] }} refusée(s)
                </a>
            </div>

            <form method="GET" action="{{ route('admin.appointments.index') }}" class="relative">
                <label for="search" class="sr-only">Rechercher un patient ou un code</label>
                <input type="search" id="search" name="search" value="{{ $search }}" placeholder="Rechercher un patient ou un code..." class="form-input w-full py-2 pe-4 ps-9 text-sm sm:w-64">
                <x-icon name="search" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
            </form>
        </div>
    </div>

    @if ($search !== '')
        <p class="mt-3 text-xs font-semibold text-slate-500">
            Résultats pour « {{ $search }} » ·
            <a href="{{ route('admin.appointments.index') }}" class="text-medical-700 hover:underline">Réinitialiser</a>
        </p>
    @endif

    <div class="mt-6 space-y-6">
        @include('admin.appointments.partials.table', [
            'sectionId' => 'pending-requests',
            'title' => 'Toutes les demandes en attente',
            'appointments' => $pendingAppointments,
            'emptyTitle' => 'Aucune demande en attente',
            'emptyText' => 'Les nouvelles demandes envoyées depuis le site apparaîtront ici.',
            'emptyIcon' => 'calendar',
        ])

        @include('admin.appointments.partials.table', [
            'sectionId' => 'accepted-requests',
            'title' => 'Demandes acceptées',
            'appointments' => $acceptedAppointments,
            'emptyTitle' => 'Aucune demande acceptée',
            'emptyText' => 'Les demandes acceptées apparaîtront ici.',
            'emptyIcon' => 'calendar-check',
        ])

        @include('admin.appointments.partials.table', [
            'sectionId' => 'refused-requests',
            'title' => 'Demandes refusées',
            'appointments' => $refusedAppointments,
            'emptyTitle' => 'Aucune demande refusée',
            'emptyText' => 'Les demandes refusées apparaîtront ici.',
            'emptyIcon' => 'x',
        ])
    </div>

    {{-- Detail drawer --}}
    <div data-drawer-overlay class="pointer-events-none fixed inset-0 z-40 bg-slate-900/40 opacity-0 transition-opacity duration-300"></div>

    <aside data-appointment-drawer aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="drawer-title"
           class="admin-drawer fixed inset-y-0 end-0 z-50 flex w-full max-w-md flex-col bg-white shadow-2xl transition-transform duration-300">
        <div class="flex items-start justify-between gap-4 border-b border-slate-100 p-5">
            <div class="min-w-0">
                <p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Demande #<span data-field="id"></span></p>
                <h2 id="drawer-title" data-field="name" class="mt-1 truncate text-lg font-extrabold text-slate-900"></h2>
                <span data-drawer-status class="badge mt-2"></span>
            </div>
            <button type="button" data-drawer-close aria-label="Fermer le panneau" class="grid size-9 shrink-0 place-items-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                <x-icon name="x" class="size-5" />
            </button>
        </div>

        <div class="flex-1 space-y-5 overflow-y-auto p-5 text-sm">
            <div class="grid grid-cols-2 gap-x-4 gap-y-4">
                <div>
                    <p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Téléphone</p>
                    <a data-field="phone" href="#" dir="ltr" class="mt-1 block font-bold text-medical-700 hover:underline"></a>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold tracking-wide text-slate-400 uppercase">E-mail</p>
                    <a data-field="email" href="#" class="mt-1 block truncate font-semibold text-slate-800 hover:underline"></a>
                </div>
                <div>
                    <p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Code de suivi</p>
                    <p data-field="tracking_code" class="mt-1 font-mono font-bold text-medical-700" dir="ltr"></p>
                </div>
                <div>
                    <p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Date &amp; heure</p>
                    <p data-field="date" class="mt-1 font-semibold text-slate-800"></p>
                    <p data-field="time" class="mt-0.5 text-xs text-slate-500" dir="ltr"></p>
                </div>
                <div>
                    <p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Type de visite</p>
                    <p data-field="visit_type" class="mt-1 font-semibold text-slate-800"></p>
                </div>
                <div>
                    <p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Mutuelle</p>
                    <p data-field="insurance" class="mt-1 font-semibold text-slate-800"></p>
                </div>
                <div>
                    <p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Demande reçue</p>
                    <p data-field="created_at" class="mt-1 font-semibold text-slate-800"></p>
                </div>
                <div>
                    <p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Langue du patient</p>
                    <p data-field="locale" class="mt-1 font-semibold text-slate-800"></p>
                </div>
            </div>

            <div>
                <p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Motif / Remarques</p>
                <p data-field="reason" class="mt-1.5 rounded-xl bg-slate-50 p-3.5 leading-relaxed whitespace-pre-line text-slate-700"></p>
            </div>

            <div data-drawer-note-wrapper class="hidden">
                <p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Note du médecin</p>
                <p data-field="doctor_note" class="mt-1.5 rounded-xl bg-amber-50 p-3.5 leading-relaxed whitespace-pre-line text-amber-900 ring-1 ring-amber-200 ring-inset"></p>
            </div>
        </div>

        <div class="space-y-3 border-t border-slate-100 p-5">
            <div class="grid grid-cols-2 gap-3">
                <button type="button" data-drawer-accept class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-500">
                    <x-icon name="check" class="size-4" />
                    <span>Accepter</span>
                </button>
                <button type="button" data-drawer-refuse class="inline-flex items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-bold text-rose-700 transition hover:bg-rose-100">
                    <x-icon name="x" class="size-4" />
                    <span>Refuser</span>
                </button>
            </div>

            <a data-drawer-whatsapp href="#" target="_blank" rel="noopener" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#25D366] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#20bd5a]">
                <x-icon name="whatsapp" class="size-4" />
                <span data-whatsapp-label>WhatsApp</span>
            </a>

            <form data-drawer-delete method="POST" action="#" data-confirm="Supprimer définitivement cette demande de rendez-vous ?" class="text-center">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400 transition hover:text-rose-600">
                    <x-icon name="trash" class="size-3.5" />
                    <span>Supprimer la demande</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Accept / refuse modal --}}
    <div data-status-modal class="fixed inset-0 z-[60] hidden">
        <div class="flex h-full items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/50" data-modal-close aria-hidden="true"></div>

            <div role="dialog" aria-modal="true" aria-labelledby="status-modal-title" class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 id="status-modal-title" data-modal-title class="text-lg font-extrabold text-slate-900">Décision</h2>
                        <p data-modal-patient class="mt-1 text-xs font-medium text-slate-500"></p>
                    </div>
                    <button type="button" data-modal-close aria-label="Fermer" class="grid size-9 shrink-0 place-items-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                        <x-icon name="x" class="size-5" />
                    </button>
                </div>

                <form data-status-form method="POST" action="#" class="mt-5 space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="accepted">

                    <div>
                        <label for="doctor_note" class="form-label">Note pour le patient (optionnel)</label>
                        <textarea id="doctor_note" name="doctor_note" rows="3" maxlength="500" placeholder="Ex. : Venez à 10h30 / Cabinet complet ce jour, merci de rechoisir." class="form-textarea"></textarea>
                        <p class="mt-1.5 text-xs text-slate-500">Cette note sera incluse dans le message WhatsApp envoyé au patient.</p>
                    </div>

                    <div class="flex flex-col gap-2.5 sm:flex-row">
                        <button type="submit" data-modal-submit class="inline-flex flex-1 items-center justify-center rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-500">
                            Accepter
                        </button>
                        <button type="submit" name="notify" value="1" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-800 transition hover:bg-emerald-100">
                            <x-icon name="whatsapp" class="size-4" />
                            Enregistrer + WhatsApp
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
