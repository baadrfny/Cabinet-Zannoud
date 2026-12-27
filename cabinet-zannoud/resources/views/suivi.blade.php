@extends('layouts.app')

@section('title', __('messages.tracking.heading').' — Dr Mohamed Zannoud')

@section('content')
<style>
    body { background:#061510 !important; }
    .sv { min-height:70vh; padding:4rem 1rem; color:#c9d9d2; background:radial-gradient(45% 40% at 20% 10%, rgb(52 211 153/.18), transparent), radial-gradient(40% 40% at 85% 60%, rgb(167 139 250/.16), transparent); }
    .sv-box { max-width:34rem; margin:0 auto 1.5rem; padding:1.75rem; border:1px solid #1f4538; border-radius:1.5rem; background:#0c241d; animation:sv-in .6s ease both; }
    .sv h1 { font-size:2rem; font-weight:800; text-align:center; margin-bottom:1.5rem; color:#effcf6; }
    .sv label { display:block; margin-bottom:.35rem; font-size:.875rem; font-weight:600; }
    .sv input { width:100%; margin-bottom:1rem; padding:.8rem 1rem; border:1px solid #2c5245; border-radius:.75rem; background:#08201a; color:#fff; }
    .sv input:focus { outline:3px solid rgb(34 211 238/.35); border-color:#22d3ee; }
    .sv button { width:100%; padding:.9rem; border-radius:99px; font-weight:700; color:#fff; background:linear-gradient(90deg,#17765a,#0e7490); transition:.25s; cursor:pointer; }
    .sv button:hover { translate:0 -2px; box-shadow:0 0 24px rgb(34 211 238/.4); }
    .sv-status { display:inline-block; padding:.4rem 1rem; border-radius:99px; font-weight:800; color:#061510; background:rgb(var(--c)); animation:sv-pulse 2s infinite; }
    .sv dl > div { display:flex; justify-content:space-between; gap:1rem; padding:.7rem 0; border-bottom:1px solid #1a3a30; }
    .sv dd { font-weight:700; color:#fff; }
    .sv-hint { font-size:.75rem; line-height:1.6; color:#7f9d91; }
    .sv-help { margin:-.5rem 0 1rem; }
    .sv-error { margin:-.5rem 0 1rem; font-size:.8rem; font-weight:600; color:#fda4af; }
    .sv-code { margin:.25rem 0 0; font-family:monospace; font-size:.8rem; font-weight:700; letter-spacing:.12em; color:#7f9d91; }
    .sv-note { margin-top:1rem; padding:.9rem 1rem; border:1px solid #4d3f1f; border-radius:.9rem; background:rgb(251 191 36/.08); font-size:.875rem; line-height:1.7; }
    .sv-note b { color:#fde68a; }
    .sv-actions { display:flex; flex-wrap:wrap; gap:.75rem; margin-top:1.25rem; }
    .sv-actions a { flex:1 1 12rem; padding:.8rem 1rem; border:1px solid #2c5245; border-radius:99px; font-size:.875rem; font-weight:700; text-align:center; color:#d9f7ec; transition:.25s; }
    .sv-actions a:hover { border-color:#22d3ee; background:rgb(34 211 238/.08); }
    @keyframes sv-in { from { opacity:0; translate:0 24px; } }
    @keyframes sv-pulse { 0% { box-shadow:0 0 0 0 rgb(var(--c)/.6); } 70%,100% { box-shadow:0 0 0 12px transparent; } }
    @media (prefers-reduced-motion:reduce) { .sv * { animation:none !important; } }
</style>

<section class="sv">
    <h1>{{ __('messages.tracking.heading') }}</h1>

    <form method="POST" action="{{ route('appointments.track.search') }}" class="sv-box">
        @csrf
        <h2 class="sr-only">{{ __('messages.tracking.form_title') }}</h2>

        <label for="tracking_code">{{ __('messages.tracking.code_label') }} <span aria-hidden="true">*</span></label>
        <input id="tracking_code" name="tracking_code" value="{{ old('tracking_code', request('code')) }}" required maxlength="30" autocomplete="off" placeholder="{{ __('messages.tracking.code_placeholder') }}" dir="ltr">
        @error('tracking_code')
            <p class="sv-error" role="alert">{{ $message }}</p>
        @enderror

        <label for="phone">{{ __('messages.tracking.phone_label') }}</label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="20" inputmode="tel" autocomplete="tel" placeholder="{{ __('messages.tracking.phone_placeholder') }}" dir="ltr">
        <p class="sv-hint sv-help">{{ __('messages.tracking.phone_hint') }}</p>
        @error('phone')
            <p class="sv-error" role="alert">{{ $message }}</p>
        @enderror

        <button type="submit">{{ __('messages.tracking.check') }}</button>
    </form>

    @if ($appointment)
        @php
            $statusColor = [
                'pending' => '251 191 36',
                'accepted' => '52 211 153',
                'refused' => '251 113 133',
            ][$appointment->status->value] ?? '52 211 153';
        @endphp

        <div class="sv-box" role="status" data-tracked-appointment>
            <h2 class="sr-only">{{ __('messages.tracking.result_title') }}</h2>
            <span class="sv-status" style="--c: {{ $statusColor }}">{{ $appointment->status->label() }}</span>
            <p class="sv-code" dir="ltr">{{ $appointment->tracking_code }}</p>

            <dl style="margin-top:1rem">
                <div>
                    <dt>{{ __('messages.tracking.patient_label') }}</dt>
                    <dd>{{ $appointment->full_name }}</dd>
                </div>
                <div>
                    <dt>{{ __('messages.tracking.date_label') }}</dt>
                    <dd>{{ $appointment->appointment_date->copy()->locale(app()->getLocale())->translatedFormat('l d F Y') }}</dd>
                </div>
                <div>
                    <dt>{{ __('messages.tracking.time_label') }}</dt>
                    <dd dir="ltr">{{ $appointment->appointment_time }}</dd>
                </div>
                <div>
                    <dt>{{ __('messages.fields.visit_type') }}</dt>
                    <dd>{{ $appointment->visit_type->label() }}</dd>
                </div>
            </dl>

            @if ($appointment->status === \App\Enums\AppointmentStatus::Refused && filled($appointment->doctor_note))
                <div class="sv-note">
                    <b>{{ __('messages.tracking.note_label') }} :</b>
                    <p style="margin-top:.35rem; white-space:pre-line">{{ $appointment->doctor_note }}</p>
                </div>
            @endif

            <div class="sv-actions">
                <a href="{{ route('appointments.track') }}">{{ __('messages.tracking.another') }}</a>
                <a href="{{ route('home') }}">{{ __('messages.tracking.back_home') }}</a>
            </div>
        </div>
    @elseif (! $errors->any())
        <p class="sv-hint" style="max-width:34rem;margin:1.5rem auto 0;text-align:center">{{ __('messages.tracking.keep_code') }}</p>
    @endif
</section>
@endsection
