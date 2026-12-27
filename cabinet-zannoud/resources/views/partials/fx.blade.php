{{-- resources/views/partials/fx.blade.php --}}
<style>
:root { --fx-green:#34d399; --fx-cyan:#22d3ee; --fx-violet:#a78bfa; --fx-coral:#fb7185; --fx-amber:#fbbf24; }

/* Background: grid + moving colour glows */
body::before, body::after { content:""; position:fixed; inset:0; z-index:-1; pointer-events:none; }
body::before { background:
    linear-gradient(rgb(255 255 255/.04) 1px, transparent 1px) 0 0/44px 44px,
    linear-gradient(90deg, rgb(255 255 255/.04) 1px, transparent 1px) 0 0/44px 44px; }
body::after { background:
    radial-gradient(40% 35% at 15% 20%, rgb(52 211 153/.18), transparent),
    radial-gradient(35% 30% at 85% 35%, rgb(167 139 250/.18), transparent),
    radial-gradient(40% 30% at 50% 90%, rgb(34 211 238/.14), transparent);
    animation:fx-drift 14s ease-in-out infinite alternate; }
#rendez-vous, #contact { background:transparent !important; }

.fx-bar { position:fixed; top:0; inset-inline:0; height:3px; z-index:60; transform:scaleX(0); transform-origin:left;
    background:linear-gradient(90deg, var(--fx-green), var(--fx-cyan), var(--fx-violet), var(--fx-coral)); }
[dir=rtl] .fx-bar { transform-origin:right; }

/* Hero */
#accueil .hx-hero-bg { animation:fx-zoom 18s ease-in-out infinite alternate; }
@media (min-width:768px) { [dir=rtl] #accueil .hx-hero-bg { scale:-1 1; } }
#accueil h1 span.block, #cabinet h2 {
    background:linear-gradient(90deg, var(--fx-green), var(--fx-cyan), var(--fx-violet), var(--fx-green)) 0 0/300% 100%;
    -webkit-background-clip:text; background-clip:text; color:transparent; text-shadow:none; animation:fx-shine 8s linear infinite; }
.hx-btn, #rendez-vous button[type=submit] { position:relative; overflow:hidden; }
.hx-btn::after, #rendez-vous button[type=submit]::after { content:""; position:absolute; inset:0;
    background:linear-gradient(110deg, transparent 30%, rgb(255 255 255/.45), transparent 70%); translate:-120% 0; animation:fx-sweep 3.5s infinite; }

/* Service cards: one colour each, spotlight follows the mouse */
#services a:nth-child(4n+1) { --c:52 211 153; }
#services a:nth-child(4n+2) { --c:34 211 238; }
#services a:nth-child(4n+3) { --c:167 139 250; }
#services a:nth-child(4n)   { --c:251 113 133; }
#services a { overflow:hidden; border-color:rgb(var(--c)/.35);
    background:radial-gradient(260px at var(--x,80%) var(--y,0%), rgb(var(--c)/.3), transparent), #0c241d !important; }
#services a:hover { border-color:rgb(var(--c)); box-shadow:0 18px 45px rgb(var(--c)/.25); }
#services a > span:first-child { background:rgb(var(--c)); color:#061510; }
#services a > span:nth-child(2) { color:rgb(var(--c)); animation:hx-float 4s ease-in-out infinite; }

/* Stats: rotating gradient border */
@property --a { syntax:"<angle>"; inherits:false; initial-value:0deg; }
section[aria-label] > div { border:2px solid transparent; animation:fx-spin 6s linear infinite;
    background:linear-gradient(#0c241d,#0c241d) padding-box,
    conic-gradient(from var(--a), var(--fx-green), var(--fx-cyan), var(--fx-violet), var(--fx-coral), var(--fx-amber), var(--fx-green)) border-box !important; }
section[aria-label] > div > div:nth-child(1) svg { color:var(--fx-amber); }
section[aria-label] > div > div:nth-child(2) svg { color:var(--fx-cyan); }
section[aria-label] > div > div:nth-child(3) svg { color:var(--fx-violet); }

/* Why us */
li.group > span { transition:.4s; }
li.group:nth-child(2) > span { color:var(--fx-cyan); }
li.group:nth-child(3) > span { color:var(--fx-violet); }
li.group:nth-child(4) > span { color:var(--fx-coral); }
li.group:hover > span { rotate:-8deg; scale:1.15; }

/* Photos, steps, cards */
#cabinet img { transition:.5s; }
#cabinet img:hover { scale:1.04; rotate:-1deg; box-shadow:0 0 35px rgb(34 211 238/.35); }
#rendez-vous ol li > span { background:linear-gradient(135deg, var(--fx-green), var(--fx-violet)); color:#061510; animation:fx-pulse 2.4s infinite; }
#rendez-vous ol li:nth-child(2) > span { animation-delay:.8s; }
#rendez-vous ol li:nth-child(3) > span { animation-delay:1.6s; }
#rendez-vous .card, #contact .card { transition:.35s; }
#rendez-vous .card:focus-within, #contact .card:hover { border-color:var(--fx-cyan); box-shadow:0 0 40px rgb(34 211 238/.18); }

/* Entrance from different directions */
#cabinet > .hx-reveal:first-child { translate:-48px 0; }
#cabinet > .hx-reveal:last-child { translate:48px 0; }
#services a:nth-child(2) { transition-delay:.1s; }
#services a:nth-child(3) { transition-delay:.2s; }
#services a:nth-child(4) { transition-delay:.3s; }

@keyframes fx-drift { to { transform:translate3d(4%,-4%,0) scale(1.15); } }
@keyframes fx-zoom { to { transform:scale(1.07); } }
@keyframes fx-shine { to { background-position:300% 0; } }
@keyframes fx-sweep { 45%,100% { translate:120% 0; } }
@keyframes fx-spin { to { --a:360deg; } }
@keyframes fx-pulse { 0% { box-shadow:0 0 0 0 rgb(52 211 153/.6); } 70%,100% { box-shadow:0 0 0 12px transparent; } }
@media (prefers-reduced-motion:reduce) { *, *::before, *::after { animation:none !important; } }
</style>

<div class="fx-bar" aria-hidden="true"></div>
<script>
    const fxBar = document.querySelector('.fx-bar');
    addEventListener('scroll', () => {
        const max = document.documentElement.scrollHeight - innerHeight;
        fxBar.style.transform = `scaleX(${max > 0 ? scrollY / max : 0})`;
    }, { passive: true });

    document.querySelectorAll('#services a').forEach((card) => card.addEventListener('pointermove', (e) => {
        const r = card.getBoundingClientRect();
        card.style.setProperty('--x', `${e.clientX - r.left}px`);
        card.style.setProperty('--y', `${e.clientY - r.top}px`);
    }));
</script>

<style>
/* Hero for the dark image, blending into the services section */
#accueil { background:#061510; border-radius:0; }
#accueil::after { content:""; position:absolute; inset:0; z-index:-1; pointer-events:none;
    background:linear-gradient(0deg, #061510 0, transparent 28%),
               linear-gradient(90deg, rgb(6 21 16/.92) 0, rgb(6 21 16/.6) 38%, transparent 62%); }
[dir=rtl] #accueil::after {
    background:linear-gradient(0deg, #061510 0, transparent 28%),
               linear-gradient(270deg, rgb(6 21 16/.92) 0, rgb(6 21 16/.6) 38%, transparent 62%); }
@media (max-width:767px) { #accueil::after, [dir=rtl] #accueil::after { background:rgb(6 21 16/.72); } }
#accueil .hx-pill { color:#a7f3d0; border-color:#34d399; }
#accueil .hx-pill svg { color:#34d399; }
#accueil p { color:#e1ece7; }
#services { padding-top:1.5rem; }
</style>