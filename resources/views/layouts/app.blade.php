<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Katalogs') · Bibliotēka 2.0</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%236e1a26'/%3E%3Crect x='7' y='7' width='5' height='18' rx='1' fill='%23fff3f1'/%3E%3Crect x='13.5' y='9' width='5' height='16' rx='1' fill='%23e6b450'/%3E%3Crect x='20' y='8' width='5' height='17' rx='1' transform='rotate(8 22 16)' fill='%237fa8ff'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100,400;100,600;100,800;125,800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light dark;
            --bg: light-dark(#ffffff, #141011);
            --panel: light-dark(#f6f1f0, #1f191a);
            --card: light-dark(#ffffff, #241d1e);
            --ink: light-dark(#1d1516, #f4eeee);
            --muted: light-dark(#6c5d5f, #b3a5a6);
            --line: light-dark(#e7dedd, #372c2d);
            --cloth: #6e1a26;
            --cloth-deep: #4f111b;
            --cloth-ink: #fff3f1;
            --gold: #e6b450;
            --accent: light-dark(#1f5fd1, #8db2ff);
            --ok: light-dark(#17703f, #72d6a0);
            --ok-bg: light-dark(#e4f4ea, #15301f);
            --warn: light-dark(#b3261e, #ff8f85);
            --warn-bg: light-dark(#fde8e6, #3a1815);
            --shadow: 0 1px 2px rgb(40 10 15 / .06), 0 6px 24px rgb(40 10 15 / .07);
        }
        * { box-sizing: border-box; min-width: 0; }
        html { scroll-padding-top: 72px; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 16px/1.55 Archivo, system-ui, sans-serif; overflow-x: clip; }
        a { color: var(--accent); text-underline-offset: 3px; }
        code { font-size: .9em; overflow-wrap: anywhere; }
        .wrap { max-width: 1240px; margin: 0 auto; padding-inline: max(16px, 4vw); }

        /* Galvene */
        header.site { background: var(--cloth); color: var(--cloth-ink); }
        .top { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 20px; padding-block: 14px; }
        .brand { display: flex; align-items: center; gap: 12px; color: inherit; text-decoration: none; margin-right: auto; }
        .brand svg { flex: none; }
        .brand b { display: block; font-size: 22px; font-weight: 800; font-stretch: 125%; line-height: 1.05; }
        .brand span { display: block; font-size: 13px; opacity: .8; }
        .tools { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .tools select { min-height: 40px; width: auto; background: var(--cloth-deep); color: var(--cloth-ink); border: 1px solid rgb(255 255 255 / .25); font-size: 15px; }
        .who { display: flex; align-items: center; gap: 8px; font-size: 14px; }
        .avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--gold); color: #3b0d14; display: grid; place-items: center; font-weight: 800; }
        .ghost { background: transparent; color: var(--cloth-ink); border: 1px solid rgb(255 255 255 / .35); min-height: 40px; padding: 6px 14px; }
        .ghost:hover { background: rgb(255 255 255 / .1); }
        nav.tabs { display: flex; gap: 2px; overflow-x: auto; scrollbar-width: none; }
        nav.tabs a { flex: none; color: var(--cloth-ink); text-decoration: none; padding: 11px 16px; border-radius: 10px 10px 0 0; font-weight: 600; opacity: .85; }
        nav.tabs a:hover { opacity: 1; background: rgb(255 255 255 / .08); }
        nav.tabs a.on { background: var(--bg); color: var(--ink); opacity: 1; }

        main { padding-block: 32px 72px; }
        h1 { font-size: clamp(32px, 4.5vw, 48px); line-height: 1.05; margin: 0 0 8px; font-weight: 800; font-stretch: 125%; letter-spacing: -.01em; }
        h2 { font-size: 21px; line-height: 1.2; margin: 0 0 14px; font-weight: 800; }
        .lead { color: var(--muted); margin: 0 0 28px; max-width: 64ch; font-size: 17px; }
        .muted { color: var(--muted); }
        .small { font-size: 14px; }

        .grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 360px); gap: 28px; align-items: start; }
        @media (max-width: 900px) { .grid { grid-template-columns: minmax(0, 1fr); } }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 14px; padding: 20px; box-shadow: var(--shadow); }
        /* Atstarpe tikai kartītēm, kas stāv viena zem otras; režģī tā nobīdītu visas, izņemot pirmo */
        :not(.grid, .books, .new-books, .branches, .steps) > .card + .card { margin-top: 20px; }
        aside.card { position: sticky; top: 16px; }
        @media (max-width: 900px) { aside.card { position: static; } }

        /* Formas */
        label { display: block; font-size: 14px; font-weight: 600; margin: 12px 0 5px; }
        input, select, button, .btn { font: inherit; font-size: 16px; min-height: 44px; border-radius: 10px; }
        input, select { width: 100%; padding: 9px 12px; border: 1px solid var(--line); background: var(--bg); color: var(--ink); }
        input:hover, select:hover { border-color: var(--muted); }
        button, .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 9px 18px; border: 0; background: var(--cloth); color: var(--cloth-ink); font-weight: 600; cursor: pointer; text-decoration: none; transition: background .15s; }
        button:hover, .btn:hover { background: var(--cloth-deep); }
        .btn.line, button.line { background: transparent; color: var(--accent); border: 1px solid var(--line); }
        .btn.line:hover, button.line:hover { background: var(--panel); }
        .btn.wide, button.wide { width: 100%; margin-top: 18px; }
        :focus-visible { outline: 3px solid var(--accent); outline-offset: 2px; }
        .row { display: flex; gap: 10px; flex-wrap: wrap; align-items: end; }
        .row > * { flex: 1 1 150px; }
        .row > button, .row > .btn { flex: 0 0 auto; }
        .check { display: flex; align-items: center; gap: 10px; font-weight: 400; }
        .check input { width: 20px; min-height: 20px; height: 20px; accent-color: var(--cloth); }
        .err { color: var(--warn); font-size: 14px; margin-top: 4px; }

        /* Tabulas */
        .scroll { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid var(--line); vertical-align: middle; }
        th { font-size: 13px; color: var(--muted); font-weight: 600; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: var(--panel); }
        td form { display: flex; gap: 6px; flex-wrap: wrap; margin: 0; }
        td form select { width: auto; flex: 1 1 150px; min-height: 40px; }
        td form button { min-height: 40px; white-space: nowrap; }
        .num { font-variant-numeric: tabular-nums; }
        .empty { text-align: center; padding: 36px 12px; color: var(--muted); }

        .tag { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; line-height: 1.3; padding: 3px 10px; border-radius: 99px; background: var(--panel); color: var(--muted); max-width: 100%; }
        .tag::before { content: ""; flex: none; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
        .tag.ok { background: var(--ok-bg); color: var(--ok); }
        .tag.out { background: var(--warn-bg); color: var(--warn); }
        .late { color: var(--warn); font-weight: 600; }

        .flash { display: flex; align-items: center; gap: 12px; padding: 13px 16px; border-radius: 12px; margin-bottom: 24px; font-weight: 600; }
        .flash.ok { background: var(--ok-bg); color: var(--ok); }
        .flash.err { background: var(--warn-bg); color: var(--warn); }
        .flash button { margin-left: auto; background: transparent; color: inherit; min-height: 32px; padding: 4px 10px; }

        /* Skaitļi */
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 14px; margin: 0 0 28px; }
        .stat { background: var(--panel); border-radius: 14px; padding: 16px 18px; }
        .stat b { display: block; font-size: 34px; line-height: 1.05; font-weight: 800; font-stretch: 125%; font-variant-numeric: tabular-nums; }
        .stat span { color: var(--muted); font-size: 14px; }
        .stat.hot b { color: var(--warn); }

        /* Plaukts no grāmatu muguriņām */
        .bookshelf { position: relative; }
        /* 3D: skatāmies uz plauktu nedaudz no augšas, tāpēc redzami grāmatu augšgali un sāni */
        .shelf { display: flex; align-items: flex-end; overflow: hidden; height: 214px; padding-top: 12px;
                 perspective: 900px; perspective-origin: 50% -60%; }
        .shelf-track { display: flex; align-items: flex-end; gap: 7px; padding-right: 7px; width: max-content; flex: none;
                       transform-style: preserve-3d; animation: plaukts-ripo 60s linear infinite; will-change: transform; }
        .shelf:hover .shelf-track { animation-play-state: paused; }
        @keyframes plaukts-ripo { from { transform: translateX(-50%); } to { transform: translateX(0); } }
        /* Plaukta dēlis zem grāmatām */
        .plank { position: relative; height: 16px; border-radius: 3px;
                 background: linear-gradient(180deg, #a8714a 0 3px, #87563a 3px 60%, #6b4129);
                 box-shadow: 0 10px 22px -6px rgb(0 0 0 / .55); }
        .plank::after { content: ""; position: absolute; inset: 100% 10px auto; height: 7px; background: #4e2e1d; border-radius: 0 0 3px 3px; }
        /* Grāmatas muguriņa: apjoms, rotājuma līnijas abos galos un nosaukums */
        .spine { --c: var(--c0); --d: 58px; flex: none; position: relative; transform-style: preserve-3d; background-color: var(--c);
                 display: flex; align-items: center; justify-content: center; padding: 26px 0; transition: transform .25s;
                 background-image:
                    linear-gradient(90deg, rgb(0 0 0 / .28), rgb(255 255 255 / .14) 22%, rgb(255 255 255 / 0) 45%, rgb(0 0 0 / .12) 80%, rgb(0 0 0 / .32)),
                    linear-gradient(180deg, transparent 12px, color-mix(in srgb, currentColor 45%, transparent) 12px 14px, transparent 14px 17px, color-mix(in srgb, currentColor 45%, transparent) 17px 18px, transparent 18px calc(100% - 18px), color-mix(in srgb, currentColor 45%, transparent) calc(100% - 18px) calc(100% - 17px), transparent calc(100% - 17px) calc(100% - 14px), color-mix(in srgb, currentColor 45%, transparent) calc(100% - 14px) calc(100% - 12px), transparent calc(100% - 12px));
                 box-shadow: 0 -1px 0 rgb(255 255 255 / .12) inset; }
        .spine b { writing-mode: vertical-rl; transform: rotate(180deg); font-size: 11.5px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
                   white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-height: 100%; }
        /* Augšgals: vāki abās malās, lapas pa vidu; tas ir atlocīts uz aizmuguri */
        .spine .top { position: absolute; left: 0; bottom: 100%; width: 100%; height: var(--d); transform-origin: bottom; transform: rotateX(90deg);
                      background:
                        repeating-linear-gradient(90deg, transparent 0 2px, rgb(120 90 60 / .16) 2px 3px),
                        linear-gradient(90deg, var(--c) 0 3px, transparent 3px calc(100% - 3px), var(--c) calc(100% - 3px)),
                        linear-gradient(180deg, #e9dcc2, #f6eedc);
                      box-shadow: inset 0 -3px 0 var(--c); }
        /* Sāni: grāmatas vāks, ēnā */
        .spine .side { position: absolute; top: 0; width: var(--d); height: 100%; background: var(--c);
                       background-image: linear-gradient(90deg, rgb(0 0 0 / .38), rgb(0 0 0 / .55)); }
        .spine .side.r { left: 100%; transform-origin: left; transform: rotateY(90deg); }
        .spine .side.l { right: 100%; transform-origin: right; transform: rotateY(-90deg); }
        /* Izsniegtās grāmatas: izbalējušas (bez opacity, lai saglabātos 3D) */
        .spine.out { --c: color-mix(in srgb, var(--c0) 30%, #6d5a5c); color: rgb(255 255 255 / .55) !important; }
        .shelf-track:hover .spine:hover { transform: translateY(-10px); }

        footer.site { border-top: 1px solid var(--line); padding-block: 22px; color: var(--muted); font-size: 14px; }
        footer.site .wrap { display: flex; flex-wrap: wrap; gap: 8px 24px; justify-content: space-between; }

        @media (max-width: 600px) {
            table { font-size: 14px; }
            .stack thead { display: none; }
            .stack tr { display: grid; padding-block: 12px; border-bottom: 1px solid var(--line); }
            .stack td { display: flow-root; border: 0; padding: 3px 0 3px 8.5em; }
            .stack td::before { content: attr(data-l); float: left; width: 8em; margin-left: -8.5em; color: var(--muted); font-size: 13px; }
            .stack td:empty { display: none; }
            .brand b { font-size: 19px; }
            .tools { width: 100%; flex-wrap: nowrap; }
            .tools form:first-child { flex: 1; }
            .tools select { width: 100%; }
            .who span:last-child { display: none; }
        }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
    </style>
    @stack('head')
</head>
<body>
<header class="site">
    <div class="wrap">
        <div class="top">
            <a class="brand" href="{{ route('sakums') }}">
                <svg width="40" height="40" viewBox="0 0 32 32" aria-hidden="true"><rect width="32" height="32" rx="8" fill="#4f111b"/><rect x="7" y="7" width="5" height="18" rx="1" fill="#fff3f1"/><rect x="13.5" y="9" width="5" height="16" rx="1" fill="#e6b450"/><rect x="20" y="8" width="5" height="17" rx="1" transform="rotate(8 22 16)" fill="#8db2ff"/></svg>
                <span><b>Bibliotēka 2.0</b><span>Pilsētas bibliotēkas reģistrs</span></span>
            </a>
            <div class="tools">
                @auth
                    <form method="post" action="{{ route('darba-filiale') }}">
                        @csrf
                        <select id="darba-filiale" name="filiales_id" aria-label="Darba filiāle" onchange="this.form.submit()">
                            <option value="">Visas filiāles</option>
                            @foreach ($visasFiliales as $f)
                                <option value="{{ $f->id }}" @selected($darbaFiliale == $f->id)>{{ $f->nosaukums }}</option>
                            @endforeach
                        </select>
                    </form>
                    <div class="who">
                        <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span>{{ auth()->user()->name }}</span>
                    </div>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="ghost">Iziet</button>
                    </form>
                @else
                    <a class="btn ghost" href="{{ route('login') }}">Darbinieku ieeja</a>
                @endauth
            </div>
        </div>
        <nav class="tabs" aria-label="Sadaļas">
            <a href="{{ route('sakums') }}" @class(['on' => request()->routeIs('sakums')])>Sākums</a>
            <a href="{{ route('katalogs') }}" @class(['on' => request()->routeIs('katalogs')])>Katalogs</a>
            @auth
                @foreach (['izsniegumi' => 'Izsniegšana', 'lasitaji' => 'Lasītāji', 'eksemplari' => 'Eksemplāri un filiāles', 'vesture' => 'Vēsture un pārbaude'] as $r => $nos)
                    <a href="{{ route($r) }}" @class(['on' => request()->routeIs($r)])>{{ $nos }}</a>
                @endforeach
            @endauth
        </nav>
    </div>
</header>

<main class="wrap">
    @if (session('ok'))
        <div class="flash ok" role="status">✓ {{ session('ok') }} <button type="button" onclick="this.parentElement.remove()" aria-label="Aizvērt">✕</button></div>
    @endif
    @if ($errors->any() && ! request()->routeIs('login'))
        <div class="flash err" role="alert">{{ $errors->first() }} <button type="button" onclick="this.parentElement.remove()" aria-label="Aizvērt">✕</button></div>
    @endif
    @yield('content')
</main>

<footer class="site">
    <div class="wrap">
        <span>Bibliotēka 2.0</span>
        <span>{{ $visasFiliales->count() }} filiāles · {{ $visasFiliales->pluck('nosaukums')->join(', ') }}</span>
    </div>
</footer>
<script>
    // Mobilajā skatā katrai tabulas šūnai parāda kolonnas nosaukumu
    for (const c of document.querySelectorAll('.stack td')) {
        let i = 0, p = c; while (p = p.previousElementSibling) i += p.colSpan;
        c.dataset.l = c.closest('table').rows[0].cells[i]?.textContent || '';
    }
</script>
</body>
</html>
