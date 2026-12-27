{{-- resources/views/partials/fx-layout.blade.php --}}
<style>
body > header { background:rgb(6 21 16/.82) !important; border-color:transparent; backdrop-filter:blur(14px); }
body > header::after { content:""; position:absolute; inset:auto 0 0; height:2px;
    background:linear-gradient(90deg,#34d399,#22d3ee,#a78bfa,#fb7185,#34d399) 0 0/200% 100%; animation:fxl-line 6s linear infinite; }
body > header > div > a .text-sm { color:#effcf6; }
body > header > div > a .text-xs { color:#5fd3a8; }
body > header > div > a > span:first-child { background:linear-gradient(135deg,#17765a,#0e7490); transition:.3s; }
body > header > div > a:hover > span:first-child { rotate:-8deg; scale:1.08; }
body > header > div > nav a { position:relative; color:#c9d9d2; padding-block:.5rem; }
body > header > div > nav a::after { content:""; position:absolute; inset-inline:0; bottom:0; height:2px; border-radius:2px;
    background:linear-gradient(90deg,#34d399,#22d3ee); scale:0 1; transition:.3s; }
body > header > div > nav a:hover, body > header > div > nav a.is-active { color:#fff; }
body > header > div > nav a:hover::after, body > header > div > nav a.is-active::after { scale:1 1; }
body > header [hreflang] { color:#93a9a0; }
body > header [hreflang="{{ app()->getLocale() }}"] { color:#34d399; }
body > header .btn-primary { background:linear-gradient(90deg,#17765a,#0e7490); color:#fff; border-radius:99px; }
body > header .btn-primary:hover { box-shadow:0 0 24px rgb(34 211 238/.4); }
body > header [data-nav-toggle] { color:#effcf6; border-color:#1f4538; }
#mobile-menu { background:#08201a !important; border-color:#1f4538; }
#mobile-menu a:not(.btn-primary) { color:#e1ece7; }
#mobile-menu a:not(.btn-primary):hover { background:#112e25; }

body > footer { background:#04110d !important; color:#b1c4bc; border-top:1px solid #1f4538; }
body > footer h2, body > footer .text-white { color:#fff; }
body > footer h2 { color:#5fd3a8; }
body > footer p { color:#93a9a0; }
body > footer svg { color:#34d399; }
body > footer a { transition:.25s; }
body > footer ul a:hover { color:#22d3ee; translate:4px 0; display:inline-block; }

[data-flash] { background:#17765a !important; color:#fff; }
a[aria-label][class*="bottom-5"] { animation:fxl-pulse 2.2s infinite; }

@keyframes fxl-line { to { background-position:200% 0; } }
@keyframes fxl-pulse { 0% { box-shadow:0 0 0 0 rgb(37 211 102/.6); } 70%,100% { box-shadow:0 0 0 16px transparent; } }
@media (prefers-reduced-motion:reduce) { body > header::after, a[aria-label][class*="bottom-5"] { animation:none; } }
</style>
<script>
    const fxlLinks = document.querySelectorAll('body > header > div > nav a');
    const fxlSpy = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (e.isIntersecting) fxlLinks.forEach((a) => a.classList.toggle('is-active', a.hash === '#' + e.target.id));
    }), { rootMargin: '-40% 0px -55% 0px' });
    document.querySelectorAll('section[id]').forEach((s) => fxlSpy.observe(s));
</script>