@extends('layouts.app')

@section('title', "Dr Mohamed Zannoud — Urologue à Nador | Cabinet d'urologie")

@section('content')
<style>
    /* Green palette from the mockup. Recolors every brand-* class (Tailwind v4). */
    :root {
        --color-brand-50:#f3f8f4; --color-brand-100:#e6f1ea; --color-brand-200:#cde3d6;
        --color-brand-300:#a3cab5; --color-brand-400:#6aa88a; --color-brand-500:#2f8a69;
        --color-brand-600:#17765a; --color-brand-700:#11684f; --color-brand-800:#0b4a3a;
        --color-brand-900:#08382c; --color-brand-950:#05231c;
    }
    html { scroll-behavior:smooth; }
    /* One system for images, buttons, borders and fields */
    #accueil img, #services img, #cabinet img { opacity:1 !important; filter:none; }
    :is(#rendez-vous, #contact) :is(.btn-primary, .btn-secondary, a[href*="wa.me"].btn-sm) { display:inline-flex; align-items:center; justify-content:center; gap:.5rem; min-height:2.75rem; border-radius:99px; font-weight:700; transition:.25s; }
    :is(#rendez-vous, #contact) .btn-primary { background:var(--color-brand-800); border:1px solid var(--color-brand-800); color:#fff; }
    :is(#rendez-vous, #contact) .btn-secondary { background:#fff; border:1px solid var(--color-brand-200); color:var(--color-brand-900); }
    :is(#rendez-vous, #contact) :is(.btn-primary, .btn-secondary, .btn-sm):hover { transform:translateY(-2px); box-shadow:0 8px 20px rgb(11 74 58 / .18); }
    :is(#rendez-vous, #contact) .card { border:1px solid var(--color-brand-100); border-radius:1.5rem; box-shadow:0 10px 30px rgb(5 35 28 / .06); }
    :is(.form-input, .form-select, .form-textarea) { border-radius:.75rem; border-color:var(--color-brand-200); }
    :is(.form-input, .form-select):not(textarea) { min-height:2.9rem; }
    :is(.form-input, .form-select, .form-textarea):focus { border-color:var(--color-brand-600); outline:3px solid rgb(23 118 90 / .2); }
    :is(a, button):focus-visible { outline:3px solid var(--color-brand-500); outline-offset:3px; }
    section[id] { scroll-margin-top:5rem; }
    /* Hero: green background, text on one side, framed photo on the other */
    .hx-hero { position:relative; isolation:isolate; overflow:hidden; min-height:600px; display:flex; align-items:center; background:radial-gradient(circle at 75% 45%, #17604a 0, #0a2d22 32%, #061510 68%); }
    [dir=rtl] .hx-hero { background:radial-gradient(circle at 25% 45%, #17604a 0, #0a2d22 32%, #061510 68%); }
    .hx-grid { display:grid; gap:3.5rem; align-items:center; }
    @media (min-width:900px) { .hx-grid { grid-template-columns:minmax(0,1fr) 370px; } }
    .hx-photo { position:relative; width:100%; max-width:350px; margin-inline:auto; }
    .hx-photo::before { content:""; position:absolute; inset:0; translate:18px 18px; border:2px solid #4cc79a; border-radius:180px 180px 32px 32px; }
    [dir=rtl] .hx-photo::before { translate:-18px 18px; }
    .hx-photo::after { content:""; position:absolute; z-index:-1; inset-inline-start:-36px; bottom:40px; width:110px; height:150px; background:radial-gradient(#4cc79a 2px, transparent 2.5px) 0 0 / 18px 18px; opacity:.6; }
    .hx-photo img { position:relative; display:block; width:100%; aspect-ratio:4/5; object-fit:cover; object-position:center 20%; border:6px solid #e6f1ea; border-radius:180px 180px 32px 32px; box-shadow:0 25px 60px rgb(0 0 0 / .45); }
    .hx-pill { display:inline-flex; align-items:center; gap:.5rem; border:1px solid var(--color-brand-200); border-radius:99px; background:#fff; padding:.45rem 1rem; font-size:.75rem; font-weight:600; color:var(--color-brand-800); }
    .hx-pill-title { color:var(--color-brand-950); }
    .hx-btn { display:inline-flex; align-items:center; gap:.75rem; border-radius:99px; background:var(--color-brand-800); color:#fff; padding:.9rem 1.6rem; font-size:.875rem; font-weight:700; transition:.3s; }
    .hx-btn:hover { background:var(--color-brand-950); transform:translateY(-2px); }
    .hx-btn:hover svg { transform:translateX(4px); }
    [dir=rtl] .hx-btn:hover svg { transform:scaleX(-1) translateX(4px); }
    .hx-btn svg { transition:.3s; }
    .hx-float { animation:hx-float 5s ease-in-out infinite; }
    @keyframes hx-float { 50% { translate:0 -10px; } }
    .hx-reveal { opacity:0; translate:0 28px; }
    [data-reveal] { transition:opacity .7s ease, translate .7s ease, transform .3s, box-shadow .3s; }
    @media (prefers-reduced-motion:reduce) { .hx-float { animation:none; } html { scroll-behavior:auto; } }
    /* Dark theme */
    :root {
        color-scheme:dark;
        --color-brand-50:#0a1f19; --color-brand-100:#112e25; --color-brand-200:#1f4538;
        --color-brand-600:#4cc79a; --color-brand-700:#5fd3a8; --color-brand-900:#d5f2e5; --color-brand-950:#effcf6;
        --color-slate-900:#f1f7f4; --color-slate-800:#e1ece7; --color-slate-700:#c9d9d2; --color-slate-600:#b1c4bc; --color-slate-500:#93a9a0;
        --color-slate-300:#2c5245; --color-slate-200:#22453a; --color-slate-100:#1a3a30;
        --color-amber-50:#2a2312; --color-amber-200:#5a4a1c; --color-amber-800:#fcd97a; --color-amber-900:#fde6a8; --color-amber-950:#fef0c7;
        --color-sky-50:#0d242c; --color-medical-50:#0d242c; --color-medical-700:#7fd4e8;
    }
    body { background:#061510 !important; color:#e1ece7; }
    [class*="bg-white"], .card, .hx-pill, .form-input, .form-select, .form-textarea { background-color:#0c241d !important; }
    .to-white { --tw-gradient-to:#0c241d; }
    .text-brand-800, .eyebrow { color:#7ee0b9 !important; }
    .eyebrow { background:#112e25; border-color:#1f4538; }
    .form-input, .form-select, .form-textarea { color:#effcf6; }
    #accueil .hx-btn, .hx-btn:hover { background:#17765a; color:#fff; }
    :is(#rendez-vous, #contact) .btn-secondary { background:#0c241d; color:#d5f2e5; }
    .hx-copy { text-shadow:0 1px 3px #061510, 0 0 18px #061510; }
    .hx-copy .hx-btn { text-shadow:none; }
    #rendez-vous h2 { font-size:clamp(1.75rem, 3vw, 2.25rem); line-height:1.2; text-wrap:balance; }
</style>

{{-- Hero --}}
<section id="accueil" class="hx-hero rounded-b-3xl">
    <div class="hx-grid relative mx-auto w-full max-w-6xl px-4 pt-12 pb-32 sm:px-6 lg:px-8">
        <div class="hx-copy max-w-xl text-start" data-reveal>
            <span class="hx-pill"><x-icon name="stethoscope" class="size-4" />{{ __('messages.hero.badge') }}</span>
            <h1 class="mt-6 text-4xl leading-[1.1] font-extrabold tracking-tight text-brand-950 sm:text-5xl xl:text-6xl">
                {{ __('messages.hero.title_before') }}
                <span class="block text-brand-600">{{ __('messages.hero.title_accent') }}</span>
            </h1>
            <p class="mt-6 max-w-md leading-relaxed text-slate-700">{{ __('messages.hero.subtitle') }}</p>
            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="#rendez-vous" class="hx-btn">{{ __('messages.hero.cta_booking') }}<x-icon name="arrow-right" class="size-4 flip-rtl" /></a>
                <a href="tel:{{ config('cabinet.phone_tel') }}" class="group flex items-center gap-3 text-sm font-bold text-brand-950">
                    <span class="grid size-12 place-items-center rounded-full border border-brand-200 bg-white transition group-hover:scale-110"><x-icon name="phone" class="size-4" /></span>
                    <span dir="ltr">{{ config('cabinet.phone') }}</span>
                </a>
                <a href="{{ route('appointments.track') }}" class="hx-pill transition hover:border-brand-400">{{ __('messages.hero.cta_track') }}</a>
            </div>
        </div>

        <div class="hx-photo">
            <img src="{{ asset('images/doctor.jpeg') }}" alt="{{ __('messages.hero.portrait_alt') }}" width="995" height="1280" fetchpriority="high">
        </div>
    </div>

    <div class="hx-float absolute end-4 bottom-4 flex items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-xl shadow-brand-900/10 lg:end-8 lg:bottom-8">
        <x-icon name="star" class="size-7 fill-current text-brand-700" />
        <span><b class="block text-lg text-brand-950" dir="ltr">{{ __('messages.hero.rating_value') }}</b><span class="text-xs text-slate-500">{{ __('messages.hero.rating_label') }}</span></span>
    </div>
</section>

{{-- Services --}}
@if ($services->isNotEmpty())
    <section id="services" class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <h2 class="sr-only">{{ __('messages.sections.services_title') }}</h2>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($services as $service)
                <a href="#rendez-vous" data-reveal class="group relative flex flex-col rounded-3xl border border-brand-100 bg-gradient-to-br to-white p-6 hover:-translate-y-2 hover:shadow-xl {{ ['from-brand-100', 'from-sky-50', 'from-brand-50', 'from-amber-50'][$loop->index % 4] }}">
                    <span class="absolute end-4 top-4 grid size-9 place-items-center rounded-full bg-brand-300 text-white transition group-hover:bg-brand-800"><x-icon name="arrow-right" class="size-4 flip-rtl" /></span>
                    <span class="grid size-24 place-items-center text-brand-700 transition duration-500 group-hover:scale-110">
                        {{-- Optional 3D picture: public/images/services/{icon}.png --}}
                        @if (file_exists(public_path('images/services/'.$service->icon.'.png')))
                            <img src="{{ asset('images/services/'.$service->icon.'.png') }}" alt="" class="size-full object-contain" loading="lazy">
                        @else
                            <x-icon :name="$service->icon" class="size-16" />
                        @endif
                    </span>
                    <h3 class="mt-6 font-bold text-brand-950">{{ $service->title() }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $service->description() }}</p>
                </a>
            @endforeach
        </div>
    </section>
@endif

{{-- About --}}
<section id="cabinet" class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-10 sm:px-6 lg:grid-cols-2 lg:px-8">
    <div data-reveal>
        <img src="{{ asset('images/photo-cabinet.jpeg') }}" alt="{{ __('messages.about.gallery_4_alt') }}" class="aspect-[16/10] w-full rounded-3xl object-cover shadow-xl" loading="lazy">
        <div class="mt-4 grid grid-cols-3 gap-4">
            @foreach (['dor-chambre.jpeg' => 'gallery_1_alt', 'bereau.jpeg' => 'gallery_2_alt', 'chambre-cabinet.jpeg' => 'gallery_3_alt'] as $image => $altKey)
                <img src="{{ asset("images/{$image}") }}" alt="{{ __("messages.about.{$altKey}") }}" class="aspect-[4/3] w-full rounded-2xl object-cover" loading="lazy">
            @endforeach
        </div>
        <p class="mt-4 text-center text-xs font-semibold tracking-wide text-slate-500">{{ __('messages.about.gallery_caption') }}</p>
    </div>
    <div data-reveal>
        <span class="hx-pill hx-pill-title">{{ __('messages.sections.about_eyebrow') }}</span>
        <h2 class="mt-4 text-3xl font-extrabold text-brand-950 sm:text-4xl">{{ __('messages.sections.about_title') }}</h2>
        <p class="mt-5 leading-relaxed text-slate-600">{{ __('messages.about.p1') }}</p>
        <p class="mt-4 text-sm text-slate-600"><b class="text-brand-900">{{ __('messages.about.languages_label') }}:</b> {{ __('messages.about.languages_value') }}</p>
        <a href="#contact" class="hx-btn mt-7">{{ __('messages.sections.contact_title') }}<x-icon name="arrow-right" class="size-4 flip-rtl" /></a>
    </div>
</section>

{{-- Stats band --}}
<section aria-label="{{ __('messages.stats.rating_label') }}" class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="grid gap-6 rounded-3xl bg-brand-100 p-8 sm:grid-cols-3" data-reveal>
        @foreach (['rating' => 'star', 'confidential' => 'lock', 'days' => 'calendar-check'] as $key => $icon)
            <div class="flex items-center justify-center gap-4">
                <x-icon :name="$icon" class="size-9 shrink-0 text-brand-800" />
                <p><b class="block text-2xl text-brand-950">{{ __("messages.stats.{$key}_value") }}</b><span class="text-sm text-slate-600">{{ __("messages.stats.{$key}_label") }}</span></p>
            </div>
        @endforeach
    </div>
</section>

{{-- Why choose us --}}
<section class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-3 lg:px-8">
    <div data-reveal>
        <span class="hx-pill hx-pill-title">{{ __('messages.about.specialty_label') }}</span>
        <h2 class="mt-4 text-3xl font-extrabold text-brand-950">{{ __('messages.about.specialty_value') }}</h2>
        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ __('messages.about.p2') }}</p>
    </div>
    <ul class="grid grid-cols-2 gap-y-8 sm:grid-cols-4 lg:col-span-2">
        @foreach (['point_1' => 'stethoscope', 'point_2' => 'check', 'point_3' => 'calendar-check', 'point_4' => 'lock'] as $point => $icon)
            <li class="group border-s border-brand-100 px-5" data-reveal>
                <span class="grid size-12 place-items-center rounded-2xl bg-amber-50 text-brand-800 transition group-hover:bg-brand-800 group-hover:text-white"><x-icon :name="$icon" class="size-6" /></span>
                <p class="mt-4 text-sm font-bold text-brand-950">{{ __('messages.about.'.$point) }}</p>
            </li>
        @endforeach
    </ul>
</section>

{{-- Booking --}}
<section id="rendez-vous" class="bg-white py-14 lg:py-16">
    <div class="mx-auto grid max-w-6xl gap-12 px-4 sm:px-6 lg:grid-cols-5 lg:gap-10 lg:px-8">
        <div class="lg:col-span-2">
            <span class="eyebrow">{{ __('messages.sections.booking_eyebrow') }}</span>
            <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-brand-950 sm:text-4xl">{{ __('messages.sections.booking_title') }}</h2>
            <p class="mt-4 text-base leading-relaxed text-slate-600">{{ __('messages.sections.booking_subtitle') }}</p>

            <ol class="mt-8 space-y-5">
                @foreach (__('messages.booking.steps') as $index => $step)
                    <li class="flex gap-4">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-brand-800 text-sm font-extrabold text-white">{{ $index }}</span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">{{ $step['title'] }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            @if (! empty($closedDates))
                <div class="mt-8 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-900">
                    <p class="flex items-center gap-2 font-bold">
                        <x-icon name="alert" class="size-4 shrink-0" />
                        <span>{{ __('messages.booking.closed_notice') }}</span>
                    </p>
                    <ul class="mt-2 flex flex-wrap gap-2">
                        @foreach ($closedDates as $closedDate)
                            <li class="rounded-full bg-white px-3 py-1 text-xs font-bold text-amber-800 ring-1 ring-amber-200 ring-inset">{{ $closedDate }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-8 rounded-2xl border border-brand-100 bg-brand-50 px-5 py-4">
                <p class="text-sm font-bold text-brand-950">{{ __('messages.booking.contact_alt') }}</p>
                <div class="mt-3 flex flex-wrap gap-2.5">
                    <a href="tel:{{ config('cabinet.phone_tel') }}" class="btn-secondary btn-sm">
                        <x-icon name="phone" class="size-4" />
                        <span dir="ltr">{{ config('cabinet.phone') }}</span>
                    </a>
                    <a href="https://wa.me/{{ config('cabinet.whatsapp') }}?text={{ rawurlencode(__('messages.whatsapp.greeting')) }}" target="_blank" rel="noopener" class="btn-sm inline-flex items-center justify-center gap-2 rounded-xl bg-[#25D366] px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#20bd5a]">
                        <x-icon name="whatsapp" class="size-4" />
                        <span>{{ __('messages.contact.whatsapp_cta') }}</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-3">
            <div class="card p-6 sm:p-8" @if ($errors->any()) data-booking-errors @endif>
                @if (! $setting->booking_enabled)
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-center">
                        <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-white text-amber-600 shadow-sm">
                            <x-icon name="alert" class="size-6" />
                        </span>
                        <h3 class="mt-4 text-lg font-bold text-amber-950">{{ __('messages.booking.disabled_title') }}</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-amber-900">{{ __('messages.booking.disabled_text') }}</p>
                        <div class="mt-5 flex flex-wrap justify-center gap-3">
                            <a href="tel:{{ config('cabinet.phone_tel') }}" class="btn-primary">
                                <x-icon name="phone" class="size-4" />
                                <span>{{ __('messages.contact.call_cta') }}</span>
                            </a>
                            <a href="https://wa.me/{{ config('cabinet.whatsapp') }}?text={{ rawurlencode(__('messages.whatsapp.greeting')) }}" target="_blank" rel="noopener" class="btn-secondary">
                                <x-icon name="whatsapp" class="size-4" />
                                <span>{{ __('messages.contact.whatsapp_cta') }}</span>
                            </a>
                        </div>
                    </div>
                @else
                    <div>
                        <h3 class="text-xl font-extrabold text-brand-950">{{ __('messages.booking.form_title') }}</h3>
                        <p class="mt-1.5 text-sm text-slate-500">{{ __('messages.booking.form_subtitle') }}</p>
                    </div>

                    <form method="POST" action="{{ route('appointments.store') }}" class="mt-6 space-y-5" data-booking-form>
                        @csrf

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="full_name" class="form-label">{{ __('messages.fields.full_name') }} <span class="text-rose-500">*</span></label>
                                <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required maxlength="120" autocomplete="name" placeholder="{{ __('messages.booking.placeholders.name') }}" class="form-input @error('full_name') form-input-error @enderror">
                                @error('full_name')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="form-label">{{ __('messages.fields.phone') }} <span class="text-rose-500">*</span></label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required maxlength="20" inputmode="tel" autocomplete="tel" dir="ltr" placeholder="{{ __('messages.booking.placeholders.phone') }}" class="form-input @error('phone') form-input-error @enderror">
                                @error('phone')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="form-label">{{ __('messages.fields.email') }}</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="120" autocomplete="email" placeholder="{{ __('messages.booking.placeholders.email') }}" class="form-input @error('email') form-input-error @enderror">
                                @error('email')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="insurance" class="form-label">{{ __('messages.fields.insurance') }}</label>
                                <select id="insurance" name="insurance" class="form-select @error('insurance') form-input-error @enderror">
                                    @foreach (\App\Enums\Insurance::cases() as $insurance)
                                        <option value="{{ $insurance->value }}" @selected(old('insurance', 'none') === $insurance->value)>{{ $insurance->label() }}</option>
                                    @endforeach
                                </select>
                                @error('insurance')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="appointment_date" class="form-label">{{ __('messages.fields.appointment_date') }} <span class="text-rose-500">*</span></label>
                                <input type="date" id="appointment_date" name="appointment_date" value="{{ old('appointment_date') }}" required min="{{ now()->toDateString() }}" class="form-input @error('appointment_date') form-input-error @enderror">
                                @error('appointment_date')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <span id="appointment_time_label" class="form-label">{{ __('messages.fields.appointment_time') }} <span class="text-rose-500">*</span></span>
                                <div id="appointment_time" role="group" aria-labelledby="appointment_time_label"
                                     data-slots-container
                                     data-slots-url="{{ route('appointments.slots') }}"
                                     data-old-time="{{ old('appointment_time') }}"
                                     data-labels="{{ json_encode([
                                         'selectDate' => __('messages.booking.select_date_for_slots'),
                                         'loading' => __('messages.booking.loading_slots'),
                                         'empty' => __('messages.booking.no_slots'),
                                         'closed' => __('messages.booking.closed_slots'),
                                         'error' => __('messages.booking.slots_error'),
                                         'booked' => __('messages.booking.booked_slot'),
                                         'choose' => __('messages.booking.choose_time'),
                                     ]) }}"
                                     class="space-y-2">
                                    <p data-slots-message class="rounded-xl border border-dashed border-brand-200 bg-brand-50 px-3 py-2.5 text-xs font-medium text-slate-600">{{ __('messages.booking.select_date_for_slots') }}</p>
                                </div>
                                <p class="mt-1.5 text-xs text-slate-500">{{ __('messages.booking.available_slots_note') }}</p>
                                @error('appointment_time')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <fieldset>
                            <legend class="form-label">{{ __('messages.fields.visit_type') }} <span class="text-rose-500">*</span></legend>
                            <div class="grid gap-3 sm:grid-cols-3">
                                @foreach (\App\Enums\VisitType::cases() as $visitType)
                                    <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition has-[:checked]:border-brand-700 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-900 focus-within:ring-2 focus-within:ring-brand-600/20">
                                        <input type="radio" name="visit_type" value="{{ $visitType->value }}" class="size-4 accent-brand-800" @checked(old('visit_type', 'consultation') === $visitType->value)>
                                        <span>{{ $visitType->label() }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('visit_type')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <div>
                            <label for="reason" class="form-label">{{ __('messages.fields.reason') }}</label>
                            <textarea id="reason" name="reason" rows="3" maxlength="1000" placeholder="{{ __('messages.booking.placeholders.reason') }}" class="form-textarea @error('reason') form-input-error @enderror">{{ old('reason') }}</textarea>
                            @error('reason')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary w-full py-3.5 text-base">
                            <x-icon name="send" class="size-5 flip-rtl" />
                            <span>{{ __('messages.booking.submit') }}</span>
                        </button>

                        <p class="flex items-start justify-center gap-2 text-center text-xs leading-relaxed text-slate-500">
                            <x-icon name="lock" class="mt-0.5 size-3.5 shrink-0 text-brand-600" />
                            <span>{{ __('messages.booking.privacy') }}</span>
                        </p>
                    </form>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Location & contact --}}
<section id="contact" class="bg-brand-50 py-14 lg:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="eyebrow">{{ __('messages.sections.contact_eyebrow') }}</span>
            <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-brand-950 sm:text-4xl">{{ __('messages.sections.contact_title') }}</h2>
            <p class="mt-4 text-base text-slate-600">{{ __('messages.sections.contact_subtitle') }}</p>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-5">
            <div class="space-y-6 lg:col-span-2">
                <div class="card p-6 sm:p-7">
                    <h3 class="flex items-center gap-2 text-sm font-bold tracking-wide text-brand-700 uppercase">
                        <x-icon name="map-pin" class="size-4" />
                        <span>{{ __('messages.contact.address_title') }}</span>
                    </h3>
                    <p class="mt-3 text-sm leading-relaxed font-semibold text-slate-800">{{ config('cabinet.address') }}</p>

                    <h3 class="mt-6 flex items-center gap-2 text-sm font-bold tracking-wide text-brand-700 uppercase">
                        <x-icon name="phone" class="size-4" />
                        <span>{{ __('messages.contact.phone_title') }}</span>
                    </h3>
                    <div class="mt-3 space-y-2 text-sm">
                        <a href="tel:{{ config('cabinet.phone_tel') }}" class="flex items-center gap-2 font-bold text-slate-800 transition hover:text-brand-700">
                            <x-icon name="phone" class="size-4 text-brand-600" />
                            <span dir="ltr">{{ config('cabinet.phone') }}</span>
                        </a>
                        <a href="https://wa.me/{{ \App\Support\MoroccanPhone::whatsappNumber(config('cabinet.phone_alt')) }}" target="_blank" rel="noopener" class="flex items-center gap-2 font-semibold text-slate-700 transition hover:text-brand-700">
                            <x-icon name="whatsapp" class="size-4 text-[#25D366]" />
                            <span class="text-xs text-slate-500">{{ __('messages.contact.phone_alt_label') }} :</span>
                            <span dir="ltr">{{ config('cabinet.phone_alt') }}</span>
                        </a>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-2.5">
                        <a href="tel:{{ config('cabinet.phone_tel') }}" class="btn-primary btn-sm">
                            <x-icon name="phone" class="size-4" />
                            <span>{{ __('messages.contact.call_cta') }}</span>
                        </a>
                        <a href="https://wa.me/{{ config('cabinet.whatsapp') }}?text={{ rawurlencode(__('messages.whatsapp.greeting')) }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">
                            <x-icon name="whatsapp" class="size-4" />
                            <span>{{ __('messages.contact.whatsapp_cta') }}</span>
                        </a>
                    </div>
                </div>

                <div class="card p-6 sm:p-7">
                    <h3 class="flex items-center gap-2 text-sm font-bold tracking-wide text-brand-700 uppercase">
                        <x-icon name="clock" class="size-4" />
                        <span>{{ __('messages.contact.hours_title') }}</span>
                    </h3>
                    <dl class="mt-4 space-y-2 text-sm">
                        @foreach (config('cabinet.days') as $day)
                            @php($hours = $setting->hoursFor($day))
                            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-2 last:border-0 last:pb-0">
                                <dt class="font-medium text-slate-600">{{ __('messages.contact.days.'.$day) }}</dt>
                                <dd class="font-bold {{ $hours ? 'text-slate-900' : 'text-rose-500' }}" dir="ltr">
                                    @if ($hours)
                                        {{ $hours['open'] }} – {{ $hours['close'] }}
                                    @else
                                        {{ __('messages.contact.closed') }}
                                    @endif
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                    <p class="mt-4 text-xs text-slate-500">{{ __('messages.contact.note') }}</p>
                </div>
            </div>

            <div class="card flex flex-col overflow-hidden lg:col-span-3">
                <iframe
                    src="{{ config('cabinet.map_embed_url') }}"
                    title="{{ __('messages.contact.map_title') }}"
                    class="min-h-[420px] w-full flex-1 border-0"
                    style="filter: invert(92%) hue-rotate(180deg) contrast(0.9) saturate(0.85);"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen></iframe>
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-5 py-4">
                    <p class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                        <x-icon name="map-pin" class="size-4 shrink-0 text-brand-700" />
                        <span>{{ config('cabinet.address') }}</span>
                    </p>
                    <a href="{{ config('cabinet.map_url') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-sm font-bold text-brand-800 hover:text-brand-600">
                        <span>{{ __('messages.contact.directions') }}</span>
                        <x-icon name="external-link" class="size-4" />
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.remove('hx-reveal');
            observer.unobserve(entry.target);
        }), { threshold: 0.1 });
        document.querySelectorAll('[data-reveal]').forEach((el) => {
            el.classList.add('hx-reveal');
            observer.observe(el);
        });
    }
</script>
@include('partials.fx')
@endsection