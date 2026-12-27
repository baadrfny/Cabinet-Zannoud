@extends('layouts.app')

@section('title', __('messages.confirmation.title').' — Dr Mohamed Zannoud')

@section('content')
    @php
        $badgeClass = match ($appointment->status) {
            \App\Enums\AppointmentStatus::Pending => 'badge-pending',
            \App\Enums\AppointmentStatus::Accepted => 'badge-accepted',
            \App\Enums\AppointmentStatus::Refused => 'badge-refused',
        };
    @endphp

    <style>
        body { background:#061510 !important; }
        .cf { background:radial-gradient(45% 40% at 15% 15%, rgb(52 211 153/.2), transparent), radial-gradient(40% 40% at 85% 70%, rgb(167 139 250/.18), transparent); }
        .cf .card { border:2px solid transparent; border-radius:1.75rem; animation:cf-in .7s ease both, cf-spin 7s linear infinite;
            background:linear-gradient(#0c241d,#0c241d) padding-box, conic-gradient(from var(--cf-a), #34d399, #22d3ee, #a78bfa, #fb7185, #34d399) border-box; }
        .cf h1, .cf dd, .cf [data-tracking-code] { color:#effcf6; }
        .cf p, .cf dt { color:#a9c2b8; }
        .cf-icon { background:linear-gradient(135deg,#34d399,#22d3ee); color:#061510; animation:cf-pulse 2.2s infinite; }
        .cf-code, .cf dl { background:#08201a; border-color:#1f4538; }
        .cf [data-tracking-code] { text-shadow:0 0 18px rgb(34 211 238/.6); overflow-wrap:anywhere; }
        .cf .btn-primary { background:linear-gradient(90deg,#17765a,#0e7490); color:#fff; border-radius:99px; transition:.25s; }
        .cf .btn-secondary { background:transparent; border-color:#2c5245; color:#d5f2e5; border-radius:99px; transition:.25s; }
        .cf .btn-primary:hover, .cf .btn-secondary:hover { translate:0 -3px; box-shadow:0 0 24px rgb(34 211 238/.35); }
        .cf dl > div { animation:cf-in .6s ease both; }
        .cf dl > div:nth-child(2) { animation-delay:.1s; }
        .cf dl > div:nth-child(3) { animation-delay:.2s; }
        .cf dl > div:nth-child(4) { animation-delay:.3s; }
        @property --cf-a { syntax:"<angle>"; inherits:false; initial-value:0deg; }
        @keyframes cf-spin { to { --cf-a:360deg; } }
        @keyframes cf-in { from { opacity:0; translate:0 24px; } }
        @keyframes cf-pulse { 0% { box-shadow:0 0 0 0 rgb(52 211 153/.6); } 70%,100% { box-shadow:0 0 0 16px transparent; } }
        @media (prefers-reduced-motion:reduce) { .cf * { animation:none !important; } }
    </style>

    <div class="cf">
        <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="card p-6 sm:p-8">
                <div class="flex flex-col items-center text-center">
                    <span class="cf-icon grid size-14 place-items-center rounded-2xl">
                        <x-icon name="calendar-check" class="size-7" />
                    </span>
                    <h1 class="mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ __('messages.confirmation.title') }}</h1>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed">{{ __('messages.confirmation.subtitle') }}</p>
                </div>

                <div class="cf-code mt-8 rounded-2xl border p-5 text-center">
                    <p class="text-xs font-bold tracking-wide uppercase">{{ __('messages.confirmation.tracking_label') }}</p>
                    <p class="mt-2 font-mono text-2xl font-extrabold tracking-widest sm:text-3xl" dir="ltr" data-tracking-code>{{ $appointment->tracking_code }}</p>
                    <button type="button"
                            data-copy="{{ $appointment->tracking_code }}"
                            data-copied-label="{{ __('messages.confirmation.copied') }}"
                            class="btn-primary btn-sm mt-4">
                        <x-icon name="copy" class="size-4" />
                        <span data-copy-label>{{ __('messages.confirmation.copy') }}</span>
                    </button>
                    <p class="mx-auto mt-3 max-w-md text-xs leading-relaxed">{{ __('messages.confirmation.keep_code') }}</p>
                </div>

                <dl class="mt-8 grid gap-4 rounded-2xl border p-5 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-bold tracking-wide uppercase">{{ __('messages.confirmation.patient_label') }}</dt>
                        <dd class="mt-1 font-bold">{{ $appointment->full_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold tracking-wide uppercase">{{ __('messages.confirmation.status_label') }}</dt>
                        <dd class="mt-1"><span class="badge {{ $badgeClass }}">{{ $appointment->status->label() }}</span></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold tracking-wide uppercase">{{ __('messages.confirmation.date_label') }}</dt>
                        <dd class="mt-1 font-semibold">{{ $appointment->appointment_date->copy()->locale(app()->getLocale())->translatedFormat('l d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold tracking-wide uppercase">{{ __('messages.confirmation.time_label') }}</dt>
                        <dd class="mt-1 font-semibold" dir="ltr">{{ $appointment->appointment_time }}</dd>
                    </div>
                </dl>

                <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="{{ route('appointments.track', ['code' => $appointment->tracking_code]) }}" class="btn-primary">
                        <x-icon name="search" class="size-4" />
                        <span>{{ __('messages.confirmation.track_cta') }}</span>
                    </a>
                    <a href="{{ route('home') }}" class="btn-secondary">
                        <x-icon name="arrow-right" class="size-4 flip-rtl" />
                        <span>{{ __('messages.confirmation.back_home') }}</span>
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection