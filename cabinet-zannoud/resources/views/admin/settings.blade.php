@extends('layouts.admin')

@section('title', 'Paramètres du cabinet')

@section('content')
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Paramètres du cabinet</h1>
        <p class="mt-1 text-sm text-slate-500">Gérez la disponibilité des réservations, les horaires d’ouverture et les dates de fermeture.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <x-icon name="alert" class="mt-0.5 size-5 shrink-0" />
                <div>
                    <p class="font-bold">Veuillez corriger les erreurs suivantes :</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="card p-6">
            <input type="hidden" name="booking_enabled" value="0">
            <label class="flex cursor-pointer items-start justify-between gap-6">
                <span>
                    <span class="block text-base font-bold text-slate-900">Accepter les demandes de rendez-vous en ligne</span>
                    <span class="mt-1 block text-sm text-slate-500">Lorsque cette option est désactivée, le formulaire du site affiche un message invitant le patient à appeler le cabinet.</span>
                </span>
                <span class="relative mt-1 inline-flex shrink-0 items-center">
                    <input type="checkbox" name="booking_enabled" value="1" class="peer sr-only" @checked(old('booking_enabled', $setting->booking_enabled))>
                    <span class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-emerald-500 peer-focus-visible:ring-2 peer-focus-visible:ring-medical-500 peer-focus-visible:ring-offset-2"></span>
                    <span class="absolute start-0.5 top-0.5 size-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                </span>
            </label>
        </div>

        <div class="card p-6">
            <h2 class="text-base font-bold text-slate-900">Horaires d’ouverture</h2>
            <p class="mt-1 text-sm text-slate-500">Laissez les deux champs vides pour indiquer que le cabinet est fermé ce jour-là.</p>

            <div class="mt-5 space-y-4">
                @foreach (config('cabinet.days') as $day)
                    @php
                        $hours = $setting->hoursFor($day);
                        $open = old('hours.'.$day.'.open', $hours['open'] ?? '');
                        $close = old('hours.'.$day.'.close', $hours['close'] ?? '');
                    @endphp
                    <div class="flex flex-wrap items-center gap-3 border-b border-slate-100 pb-4 last:border-0 last:pb-0">
                        <label for="hours-{{ $day }}-open" class="w-28 text-sm font-bold text-slate-800">{{ __('messages.contact.days.'.$day) }}</label>
                        <div class="flex flex-wrap items-center gap-2">
                            <label for="hours-{{ $day }}-open" class="sr-only">Ouverture {{ __('messages.contact.days.'.$day) }}</label>
                            <input type="time" id="hours-{{ $day }}-open" name="hours[{{ $day }}][open]" value="{{ $open }}" step="300" class="form-input w-36 py-2 @error('hours.'.$day.'.open') form-input-error @enderror">
                            <span class="text-xs font-semibold text-slate-400">à</span>
                            <label for="hours-{{ $day }}-close" class="sr-only">Fermeture {{ __('messages.contact.days.'.$day) }}</label>
                            <input type="time" id="hours-{{ $day }}-close" name="hours[{{ $day }}][close]" value="{{ $close }}" step="300" class="form-input w-36 py-2 @error('hours.'.$day.'.close') form-input-error @enderror">
                            @if (blank($open) && blank($close))
                                <span class="rounded-full bg-rose-50 px-2.5 py-1 text-xs font-bold text-rose-600 ring-1 ring-rose-200 ring-inset">Fermé</span>
                            @endif
                        </div>
                        @error('hours.'.$day.'.open')
                            <p class="form-error w-full">{{ $message }}</p>
                        @enderror
                        @error('hours.'.$day.'.close')
                            <p class="form-error w-full">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card p-6">
            <h2 class="text-base font-bold text-slate-900">Dates de fermeture (congés, jours fériés)</h2>
            <p class="mt-1 text-sm text-slate-500">Les patients ne pourront pas demander de rendez-vous à ces dates.</p>

            <div class="mt-5 space-y-2.5" data-closed-dates>
                @foreach (old('closed_dates', $setting->closed_dates ?? []) as $closedDate)
                    @if (filled($closedDate))
                        <div data-closed-date-row class="flex items-center gap-2">
                            <label for="closed-date-{{ $loop->index }}" class="sr-only">Date de fermeture</label>
                            <input type="date" id="closed-date-{{ $loop->index }}" name="closed_dates[]" value="{{ $closedDate }}" class="form-input max-w-xs py-2">
                            <button type="button" data-remove-closed-date aria-label="Supprimer cette date" class="grid size-10 shrink-0 place-items-center rounded-xl text-rose-600 transition hover:bg-rose-50">
                                <x-icon name="trash" class="size-4" />
                            </button>
                        </div>
                    @endif
                @endforeach
            </div>

            @error('closed_dates.*')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <button type="button" data-add-closed-date class="btn-secondary btn-sm mt-4">
                <x-icon name="plus" class="size-4" />
                <span>Ajouter une date</span>
            </button>

            <template data-closed-date-template>
                <div data-closed-date-row class="flex items-center gap-2">
                    <input type="date" name="closed_dates[]" aria-label="Date de fermeture" class="form-input max-w-xs py-2">
                    <button type="button" data-remove-closed-date aria-label="Supprimer cette date" class="grid size-10 shrink-0 place-items-center rounded-xl text-rose-600 transition hover:bg-rose-50">
                        <x-icon name="trash" class="size-4" />
                    </button>
                </div>
            </template>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="btn-medical">
                <x-icon name="check" class="size-4" />
                <span>Enregistrer les modifications</span>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Annuler</a>
        </div>
    </form>
@endsection
