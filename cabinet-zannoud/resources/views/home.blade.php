@extends('layouts.app')

@section('title', "Dr Mohamed Zannoud — Urologue à Nador | Cabinet d'urologie")

@section('content')
    {{-- Hero --}}
    <section id="accueil" class="relative overflow-hidden bg-gradient-to-b from-brand-100 via-brand-50 to-white">
        <div class="pointer-events-none absolute -top-24 -end-24 size-96 rounded-full bg-brand-200/50 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-32 -start-24 size-80 rounded-full bg-brand-200/40 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:gap-10 lg:px-8 lg:py-24">
            <div class="text-start">
                <span class="eyebrow">
                    <span class="size-1.5 rounded-full bg-brand-700" aria-hidden="true"></span>
                    {{ __('messages.hero.badge') }}
                </span>

                <h1 class="mt-6 text-4xl leading-[1.15] font-extrabold tracking-tight text-brand-950 sm:text-5xl lg:text-[3.4rem]">
                    {{ __('messages.hero.title_before') }}
                    <span class="mt-1 block text-brand-700">{{ __('messages.hero.title_accent') }}</span>
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                    {{ __('messages.hero.subtitle') }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="#rendez-vous" class="btn-primary px-6 py-3.5 text-base">
                        <x-icon name="calendar" class="size-5" />
                        <span>{{ __('messages.hero.cta_booking') }}</span>
                    </a>
                    <a href="tel:{{ config('cabinet.phone_tel') }}" class="btn-secondary px-6 py-3.5 text-base">
                        <x-icon name="phone" class="size-5" />
                        <span dir="ltr">{{ config('cabinet.phone') }}</span>
                    </a>
                </div>

                <p class="mt-6 flex items-start gap-2 text-sm text-slate-500">
                    <x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-brand-700" />
                    <span>{{ config('cabinet.address') }}</span>
                </p>
            </div>

            <div class="relative mx-auto w-full max-w-md">
                <div class="absolute inset-x-6 top-6 bottom-0 rotate-3 rounded-[2.5rem] bg-brand-200/70" aria-hidden="true"></div>

                <div class="relative overflow-hidden rounded-[2.5rem] bg-brand-800 shadow-2xl shadow-brand-900/25">
                    <img src="{{ asset('images/hero-doc.jpeg') }}" alt="{{ __('messages.hero.portrait_alt') }}" class="aspect-[4/5] w-full object-cover object-top" width="864" height="1152" fetchpriority="high">
                </div>

                <div class="absolute -top-4 end-0 flex items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-lg shadow-brand-900/10 sm:-end-4">
                    <span class="grid size-10 place-items-center rounded-xl bg-amber-50 text-amber-500">
                        <x-icon name="star" class="size-5 fill-current" />
                    </span>
                    <span class="leading-tight">
                        <span class="block text-sm font-extrabold text-slate-900" dir="ltr">{{ __('messages.hero.rating_value') }}</span>
                        <span class="block text-xs font-medium text-slate-500">{{ __('messages.hero.rating_label') }}</span>
                    </span>
                </div>

                <div class="absolute bottom-6 -start-2 flex items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-lg shadow-brand-900/10 sm:-start-6">
                    <span class="grid size-10 place-items-center rounded-xl bg-brand-100 text-brand-800">
                        <x-icon name="stethoscope" class="size-5" />
                    </span>
                    <span class="leading-tight">
                        <span class="block text-sm font-extrabold text-slate-900">{{ config('cabinet.doctor') }}</span>
                        <span class="block text-xs font-medium text-slate-500">{{ __('messages.hero.card_role') }} · {{ __('messages.hero.card_location') }}</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats strip --}}
    <section aria-label="{{ __('messages.stats.rating_label') }}" class="relative z-10 -mt-6 px-4 sm:px-6 lg:px-8">
        <div class="card mx-auto grid max-w-5xl gap-6 p-6 sm:grid-cols-3 sm:p-8">
            <div class="flex items-center gap-4">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-amber-50 text-amber-500">
                    <x-icon name="star" class="size-6 fill-current" />
                </span>
                <div>
                    <p class="text-2xl font-extrabold text-slate-900" dir="ltr">{{ __('messages.stats.rating_value') }} <span class="text-sm font-semibold text-slate-500">{{ __('messages.stats.rating_label') }}</span></p>
                    <p class="text-sm text-slate-500">{{ __('messages.stats.rating_text') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-brand-100 text-brand-800">
                    <x-icon name="lock" class="size-6" />
                </span>
                <div>
                    <p class="text-2xl font-extrabold text-slate-900">{{ __('messages.stats.confidential_value') }} <span class="text-sm font-semibold text-slate-500">{{ __('messages.stats.confidential_label') }}</span></p>
                    <p class="text-sm text-slate-500">{{ __('messages.stats.confidential_text') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-medical-50 text-medical-700">
                    <x-icon name="calendar-check" class="size-6" />
                </span>
                <div>
                    <p class="text-2xl font-extrabold text-slate-900">{{ __('messages.stats.days_value') }} <span class="text-sm font-semibold text-slate-500">{{ __('messages.stats.days_label') }}</span></p>
                    <p class="text-sm text-slate-500">{{ __('messages.stats.days_text') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Services --}}
    @if ($services->isNotEmpty())
        <section id="services" class="bg-white py-20 lg:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="eyebrow">{{ __('messages.sections.services_eyebrow') }}</span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-brand-950 sm:text-4xl">{{ __('messages.sections.services_title') }}</h2>
                    <p class="mt-4 text-base text-slate-600">{{ __('messages.sections.services_subtitle') }}</p>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $service)
                        <article class="card group flex flex-col p-7 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-md">
                            <span class="grid size-12 place-items-center rounded-2xl bg-brand-100 text-brand-800 transition group-hover:bg-brand-800 group-hover:text-white">
                                <x-icon :name="$service->icon" class="size-6" />
                            </span>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">{{ $service->title() }}</h3>
                            <p class="mt-2.5 flex-1 text-sm leading-relaxed text-slate-600">{{ $service->description() }}</p>
                            <a href="#rendez-vous" class="mt-5 inline-flex items-center gap-1.5 text-sm font-bold text-brand-800 transition hover:text-brand-600">
                                <span>{{ __('messages.service_cta') }}</span>
                                <x-icon name="arrow-right" class="size-4 flip-rtl" />
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- About & gallery --}}
    <section id="cabinet" class="bg-brand-50 py-20 lg:py-24">
        <div class="mx-auto grid max-w-7xl items-center gap-14 px-4 sm:px-6 lg:grid-cols-2 lg:gap-16 lg:px-8">
            <div>
                <span class="eyebrow">{{ __('messages.sections.about_eyebrow') }}</span>
                <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-brand-950 sm:text-4xl">{{ __('messages.sections.about_title') }}</h2>
                <p class="mt-5 text-base leading-relaxed text-slate-600">{{ __('messages.about.p1') }}</p>
                <p class="mt-3 text-base leading-relaxed text-slate-600">{{ __('messages.about.p2') }}</p>

                <ul class="mt-7 grid gap-3 sm:grid-cols-2">
                    @foreach (['point_1', 'point_2', 'point_3', 'point_4'] as $point)
                        <li class="flex items-start gap-2.5 text-sm font-medium text-slate-700">
                            <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-brand-800 text-white">
                                <x-icon name="check" class="size-3" />
                            </span>
                            <span>{{ __('messages.about.'.$point) }}</span>
                        </li>
                    @endforeach
                </ul>

                <dl class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-brand-200/70 bg-white/70 px-5 py-4">
                        <dt class="text-xs font-bold tracking-wide text-brand-600 uppercase">{{ __('messages.about.specialty_label') }}</dt>
                        <dd class="mt-1 text-sm font-bold text-brand-950">{{ __('messages.about.specialty_value') }}</dd>
                    </div>
                    <div class="rounded-2xl border border-brand-200/70 bg-white/70 px-5 py-4">
                        <dt class="text-xs font-bold tracking-wide text-brand-600 uppercase">{{ __('messages.about.languages_label') }}</dt>
                        <dd class="mt-1 text-sm font-bold text-brand-950">{{ __('messages.about.languages_value') }}</dd>
                    </div>
                </dl>
            </div>

            <div>
                <div class="overflow-hidden rounded-3xl shadow-xl shadow-brand-900/10">
                    <img src="{{ asset('images/photo-cabinet.jpeg') }}" alt="{{ __('messages.about.gallery_4_alt') }}" class="aspect-[16/10] w-full object-cover" width="1600" height="1000" loading="lazy">
                </div>
                <div class="mt-4 grid grid-cols-3 gap-4">
                    <div class="overflow-hidden rounded-2xl shadow-lg shadow-brand-900/10">
                        <img src="{{ asset('images/cabinet-1.svg') }}" alt="{{ __('messages.about.gallery_1_alt') }}" class="aspect-[4/3] w-full object-cover" width="640" height="480" loading="lazy">
                    </div>
                    <div class="overflow-hidden rounded-2xl shadow-lg shadow-brand-900/10">
                        <img src="{{ asset('images/cabinet-2.svg') }}" alt="{{ __('messages.about.gallery_2_alt') }}" class="aspect-[4/3] w-full object-cover" width="640" height="480" loading="lazy">
                    </div>
                    <div class="overflow-hidden rounded-2xl shadow-lg shadow-brand-900/10">
                        <img src="{{ asset('images/cabinet-3.svg') }}" alt="{{ __('messages.about.gallery_3_alt') }}" class="aspect-[4/3] w-full object-cover" width="640" height="480" loading="lazy">
                    </div>
                </div>
                <p class="mt-3 text-center text-xs font-semibold tracking-wide text-brand-600 uppercase">{{ __('messages.about.gallery_caption') }}</p>
            </div>
        </div>
    </section>

    {{-- Booking --}}
    <section id="rendez-vous" class="bg-white py-20 lg:py-24">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-5 lg:gap-10 lg:px-8">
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
                                    <label for="preferred_date" class="form-label">{{ __('messages.fields.preferred_date') }} <span class="text-rose-500">*</span></label>
                                    <input type="date" id="preferred_date" name="preferred_date" value="{{ old('preferred_date') }}" required min="{{ now()->toDateString() }}" class="form-input @error('preferred_date') form-input-error @enderror">
                                    @error('preferred_date')
                                        <p class="form-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="preferred_period" class="form-label">{{ __('messages.fields.preferred_period') }} <span class="text-rose-500">*</span></label>
                                    <select id="preferred_period" name="preferred_period" required class="form-select @error('preferred_period') form-input-error @enderror">
                                        @foreach (\App\Enums\PreferredPeriod::cases() as $period)
                                            <option value="{{ $period->value }}" @selected(old('preferred_period', 'morning') === $period->value)>{{ $period->label() }}</option>
                                        @endforeach
                                    </select>
                                    @error('preferred_period')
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
    <section id="contact" class="bg-brand-50 py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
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
                            <a href="https://wa.me/{{ config('cabinet.whatsapp') }}" target="_blank" rel="noopener" class="flex items-center gap-2 font-semibold text-slate-700 transition hover:text-brand-700">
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
@endsection
