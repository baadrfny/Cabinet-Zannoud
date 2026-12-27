@extends('layouts.auth')

@section('title', 'Connexion — Espace médecin')

@section('content')
    <style>
        body { background:#061510 !important; }
        body::before { content:""; position:fixed; inset:-10%; z-index:-1; animation:lg-drift 12s ease-in-out infinite alternate;
            background:radial-gradient(35% 35% at 20% 25%, rgb(52 211 153/.25), transparent), radial-gradient(35% 35% at 80% 70%, rgb(167 139 250/.22), transparent), radial-gradient(30% 30% at 75% 15%, rgb(34 211 238/.18), transparent); }
        .lg { animation:lg-in .7s ease both; }
        .lg .card { border:2px solid transparent; border-radius:1.75rem; animation:lg-spin 7s linear infinite;
            background:linear-gradient(#0c241d,#0c241d) padding-box, conic-gradient(from var(--lg-a), #34d399, #22d3ee, #a78bfa, #fb7185, #34d399) border-box; }
        .lg h1, .lg .lg-name { color:#effcf6; }
        .lg .form-label, .lg .card p, .lg .lg-remember { color:#b1c4bc; }
        .lg .lg-sub, .lg .lg-back { color:#5fd3a8; }
        .lg .form-error { color:#fda4af; }
        .lg .form-input { background:#08201a; border-color:#2c5245; color:#fff; }
        .lg .form-input:focus { border-color:#22d3ee; box-shadow:0 0 0 3px rgb(34 211 238/.3); }
        .lg .form-input-error { border-color:#fb7185; }
        .lg-logo { background:linear-gradient(135deg,#34d399,#22d3ee); color:#061510; animation:lg-float 4s ease-in-out infinite; }
        .lg .btn-medical { background:linear-gradient(90deg,#17765a,#0e7490); border-radius:99px; transition:.25s; }
        .lg .btn-medical:hover { translate:0 -2px; box-shadow:0 0 28px rgb(34 211 238/.4); }
        @property --lg-a { syntax:"<angle>"; inherits:false; initial-value:0deg; }
        @keyframes lg-spin { to { --lg-a:360deg; } }
        @keyframes lg-in { from { opacity:0; translate:0 28px; } }
        @keyframes lg-float { 50% { translate:0 -6px; } }
        @keyframes lg-drift { to { transform:translate(3%,-3%) scale(1.1); } }
        @media (prefers-reduced-motion:reduce) { body::before, .lg, .lg * { animation:none !important; } }
    </style>

    <div class="lg w-full max-w-md">
        <div class="mb-6 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <span class="lg-logo grid size-12 place-items-center rounded-2xl">
                    <x-icon name="stethoscope" class="size-6" />
                </span>
                <span class="text-start leading-tight">
                    <span class="lg-name block text-base font-extrabold">Dr Mohamed Zannoud</span>
                    <span class="lg-sub block text-xs font-medium">Cabinet d’urologie · Nador</span>
                </span>
            </a>
        </div>

        <div class="card p-7 sm:p-8">
            <h1 class="text-xl font-extrabold">Espace du médecin</h1>
            <p class="mt-1.5 text-sm">Connectez-vous pour gérer les demandes de rendez-vous.</p>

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
                    <div class="relative">
                        <input type="password" id="password" name="password" required autocomplete="current-password" class="form-input pe-12 @error('password') form-input-error @enderror">
                        <button type="button" id="toggle-password" aria-label="Afficher le mot de passe" aria-pressed="false" aria-controls="password"
                                class="absolute end-1.5 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-lg text-slate-400 transition hover:text-cyan-300">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                <circle cx="12" cy="12" r="3" />
                                <path data-slash class="hidden" d="M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="lg-remember flex cursor-pointer items-center gap-2.5 text-sm font-medium">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded accent-emerald-500" @checked(old('remember'))>
                    <span>Se souvenir de moi</span>
                </label>

                <button type="submit" class="btn-medical w-full py-3.5 text-base">
                    <x-icon name="log-out" class="size-5 rotate-180" />
                    <span>Se connecter</span>
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm">
            <a href="{{ route('home') }}" class="lg-back font-semibold">&larr; Retour au site du cabinet</a>
        </p>
    </div>

    <script>
        const toggle = document.getElementById('toggle-password');
        const password = document.getElementById('password');
        toggle.addEventListener('click', () => {
            const show = password.type === 'password';
            password.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', show);
            toggle.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            toggle.querySelector('[data-slash]').classList.toggle('hidden', !show);
        });
    </script>
@endsection