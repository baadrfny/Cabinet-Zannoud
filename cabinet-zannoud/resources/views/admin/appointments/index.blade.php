@extends('layouts.admin')

@section('title', 'Demandes de rendez-vous')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Demandes de rendez-vous</h1>
            <p class="mt-1 text-sm text-slate-500">Consultez les demandes, acceptez ou refusez les créneaux et confirmez par WhatsApp.</p>
        </div>
        @if ($counts['pending'] > 0)
            <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}"
               class="inline-flex items-center gap-2 self-start rounded-full bg-amber-50 px-3.5 py-2 text-xs font-bold text-amber-700 ring-1 ring-amber-600/20 transition ring-inset hover:bg-amber-100">
                <x-icon name="hourglass" class="size-4" />
                {{ $counts['pending'] }} en attente
            </a>
        @endif
    </div>

    {{-- Appointments list --}}
    <div class="card mt-6 overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-slate-100 p-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Toutes les demandes</h2>
                <p class="mt-0.5 text-xs text-slate-500">{{ $appointments->total() }} demande(s) affichée(s)</p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <nav class="flex flex-wrap gap-1.5 text-xs font-bold" aria-label="Filtrer par statut">
                    @php
                        $statusTabs = [
                            null => ['label' => 'Toutes', 'count' => $counts['all']],
                            'pending' => ['label' => 'En attente', 'count' => $counts['pending']],
                            'accepted' => ['label' => 'Acceptées', 'count' => $counts['accepted']],
                            'refused' => ['label' => 'Refusées', 'count' => $counts['refused']],
                        ];
                    @endphp
                    @foreach ($statusTabs as $tabValue => $tab)
                        <a href="{{ route('admin.appointments.index', array_filter(['status' => $tabValue, 'search' => $search !== '' ? $search : null])) }}"
                           class="rounded-full px-3 py-1.5 transition {{ $status === $tabValue ? 'bg-medical-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $tab['label'] }} <span class="opacity-70">({{ $tab['count'] }})</span>
                        </a>
                    @endforeach
                </nav>

                <form method="GET" action="{{ route('admin.appointments.index') }}" class="relative">
                    @if ($status)
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <label for="search" class="sr-only">Rechercher un patient</label>
                    <input type="search" id="search" name="search" value="{{ $search }}" placeholder="Rechercher un patient..." class="form-input w-full py-2 pe-4 ps-9 text-sm sm:w-56">
                    <x-icon name="search" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-start text-xs font-bold tracking-wide text-slate-500 uppercase">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 text-start">Patient</th>
                        <th scope="col" class="px-5 py-3.5 text-start">Date souhaitée</th>
                        <th scope="col" class="px-5 py-3.5 text-start">Type de visite</th>
                        <th scope="col" class="px-5 py-3.5 text-start">Mutuelle</th>
                        <th scope="col" class="px-5 py-3.5 text-start">Statut</th>
                        <th scope="col" class="px-5 py-3.5 text-start">Reçue le</th>
                        <th scope="col" class="px-5 py-3.5 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($appointments as $appointment)
                        @php
                            $badgeClass = match ($appointment->status) {
                                \App\Enums\AppointmentStatus::Pending => 'badge-pending',
                                \App\Enums\AppointmentStatus::Accepted => 'badge-accepted',
                                \App\Enums\AppointmentStatus::Refused => 'badge-refused',
                            };
                            $whatsappLabel = match ($appointment->status) {
                                \App\Enums\AppointmentStatus::Accepted => 'Confirmer sur WhatsApp',
                                \App\Enums\AppointmentStatus::Refused => 'Notifier sur WhatsApp',
                                \App\Enums\AppointmentStatus::Pending => 'Contacter sur WhatsApp',
                            };
                            $drawerData = [
                                'id' => $appointment->id,
                                'name' => $appointment->full_name,
                                'phone' => $appointment->phone,
                                'email' => $appointment->email,
                                'date' => $appointment->preferred_date->translatedFormat('l d F Y'),
                                'period' => $appointment->preferred_period->label(),
                                'visit_type' => $appointment->visit_type->label(),
                                'insurance' => $appointment->insurance->label(),
                                'reason' => $appointment->reason,
                                'status' => $appointment->status->value,
                                'status_label' => $appointment->status->label(),
                                'doctor_note' => $appointment->doctor_note,
                                'created_at' => $appointment->created_at->format('d/m/Y H:i'),
                                'locale' => strtoupper($appointment->locale),
                                'whatsapp_url' => $appointment->whatsappUrl(),
                                'whatsapp_label' => $whatsappLabel,
                                'update_url' => route('admin.appointments.updateStatus', $appointment),
                                'delete_url' => route('admin.appointments.destroy', $appointment),
                            ];
                        @endphp

                        <tr data-appointment="{{ json_encode($drawerData, JSON_UNESCAPED_UNICODE) }}" tabindex="0"
                            class="cursor-pointer transition hover:bg-slate-50/80 focus:bg-medical-50/60 focus:outline-none">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-full bg-medical-50 text-xs font-extrabold text-medical-700">
                                        {{ mb_strtoupper(mb_substr($appointment->full_name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate font-bold text-slate-900">{{ $appointment->full_name }}</p>
                                        <p class="text-xs text-slate-500" dir="ltr">{{ $appointment->phone }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <p class="whitespace-nowrap font-semibold text-slate-800">{{ $appointment->preferred_date->translatedFormat('d M Y') }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $appointment->preferred_period->label() }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold whitespace-nowrap text-slate-700">{{ $appointment->visit_type->label() }}</span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-slate-600">{{ $appointment->insurance->label() }}</td>
                            <td class="px-5 py-4">
                                <span class="badge {{ $badgeClass }}">{{ $appointment->status->label() }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs whitespace-nowrap text-slate-500">{{ $appointment->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" class="rounded-lg px-2.5 py-1.5 text-xs font-bold text-medical-700 transition hover:bg-medical-50">Voir</button>
                                    <a href="{{ $appointment->whatsappUrl() }}" target="_blank" rel="noopener"
                                       title="{{ $whatsappLabel }}" aria-label="{{ $whatsappLabel }}"
                                       class="grid size-8 place-items-center rounded-lg text-[#25D366] transition hover:bg-emerald-50">
                                        <x-icon name="whatsapp" class="size-4" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                                    <x-icon name="calendar" class="size-6" />
                                </span>
                                <p class="mt-3 text-sm font-bold text-slate-700">Aucune demande de rendez-vous</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    @if ($status !== null || $search !== '')
                                        Aucune demande ne correspond à vos filtres actuels.
                                    @else
                                        Les nouvelles demandes envoyées depuis le site apparaîtront ici.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($appointments->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $appointments->links() }}
            </div>
        @endif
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
                    <p class="text-xs font-bold tracking-wide text-slate-400 uppercase">Date souhaitée</p>
                    <p data-field="date" class="mt-1 font-semibold text-slate-800"></p>
                    <p data-field="period" class="mt-0.5 text-xs text-slate-500"></p>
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
