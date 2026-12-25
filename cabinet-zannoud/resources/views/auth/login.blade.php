@extends('layouts.auth')

@section('title', 'Connexion — Espace médecin')

@section('content')
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-2xl bg-medical-700 text-white shadow-sm shadow-medical-900/20">
                    <x-icon name="stethoscope" class="size-6" />
                </span>
                <span class="text-start leading-tight">
                    <span class="block text-base font-extrabold text-brand-950">Dr Mohamed Zannoud</span>
                    <span class="block text-xs font-medium text-brand-600">Cabinet d’urologie · Nador</span>
                </span>
            </a>
        </div>

        <div class="card p-7 sm:p-8">
            <h1 class="text-xl font-extrabold text-slate-900">Espace du médecin</h1>
            <p class="mt-1.5 text-sm text-slate-500">Connectez-vous pour gérer les demandes de rendez-vous.</p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-input @error('email') form-input-error @enderror">
                    @error('email')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" class="form-input @error('password') form-input-error @enderror">
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded accent-medical-700" @checked(old('remember'))>
                    <span>Se souvenir de moi</span>
                </label>

                <button type="submit" class="btn-medical w-full py-3.5 text-base">
                    <x-icon name="log-out" class="size-5 rotate-180" />
                    <span>Se connecter</span>
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm">
            <a href="{{ route('home') }}" class="font-semibold text-brand-700 hover:text-brand-900">&larr; Retour au site du cabinet</a>
        </p>
    </div>
@endsection
