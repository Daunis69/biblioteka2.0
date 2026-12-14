@extends('layouts.app')
@section('title', 'Sākums')

@push('head')
<style>
    main { padding-top: 0; }
    .home-hero { background: var(--cloth); color: var(--cloth-ink); margin-inline: calc(50% - 50vw); padding: 40px max(16px, 4vw) 0; }
    .home-hero .in { max-width: 1240px; margin: 0 auto; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 40px; align-items: end; }
    @media (max-width: 900px) { .home-hero .in { grid-template-columns: minmax(0, 1fr); gap: 28px; } }
    .home-hero .txt { padding-bottom: 44px; }
    .home-hero h1 { font-size: clamp(36px, 5.5vw, 62px); margin-bottom: 14px; }
    .home-hero h1 em { font-style: normal; color: var(--gold); }
    .home-hero p { font-size: 18px; opacity: .88; margin: 0 0 24px; max-width: 46ch; }
    .home-hero .search { display: flex; gap: 10px; max-width: 560px; }
    .home-hero .search input { min-height: 54px; font-size: 17px; padding-inline: 16px; background: #fff; color: #1d1516; border: 0; }
    .home-hero .search button { min-height: 54px; padding-inline: 22px; background: var(--gold); color: #3b0d14; }
    .home-hero .search button:hover { background: #f0c66c; }
    .home-hero .links { margin-top: 14px; font-size: 15px; }
    .home-hero .links a { color: var(--cloth-ink); }
    .home-hero .shelf { border-bottom-color: #2e0910; height: 230px; }
    .home-hero .spine.out { color: var(--cloth-ink) !important; }
    /* Sarkanā galvene pāriet sarkanajā virsrakstā, tāpēc aktīvā cilne nav balta */
    nav.tabs a.on { background: rgb(255 255 255 / .14); color: var(--cloth-ink); }

    .home-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin: -1px 0 48px; padding-top: 28px; }
    @media (max-width: 700px) { .home-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .home-stats .stat b { font-size: 38px; }

    .sec { margin-bottom: 52px; }
    .sec-head { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
    .sec-head h2 { font-size: 27px; font-stretch: 125%; margin: 0; }

    .new-books { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
    @media (max-width: 900px) { .new-books { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 480px) { .new-books { grid-template-columns: minmax(0, 1fr); } }
    .nb { display: flex; flex-direction: column; gap: 14px; text-decoration: none; color: inherit; transition: transform .15s, box-shadow .15s; }
    .nb:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgb(40 10 15 / .13); }
    .nb .cover { height: 150px; border-radius: 6px 12px 12px 6px; display: flex; flex-direction: column; justify-content: flex-end; padding: 16px 16px 16px 24px; box-shadow: inset 10px 0 0 rgb(0 0 0 / .18); }
    .nb .cover b { font-size: 20px; line-height: 1.15; font-stretch: 125%; font-weight: 800; }
    .nb .cover span { font-size: 14px; opacity: .85; }

    .branches { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr)); gap: 16px; }
    .branch h3 { margin: 0 0 2px; font-size: 19px; }
    .branch .addr { color: var(--muted); margin: 0 0 14px; display: flex; gap: 6px; align-items: center; }
    .meter { height: 8px; border-radius: 99px; background: var(--panel); overflow: hidden; margin: 6px 0 4px; }
    .meter i { display: block; height: 100%; background: var(--ok); border-radius: 99px; }

    .steps { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 230px), 1fr)); gap: 16px; counter-reset: s; }
    .step { counter-increment: s; position: relative; padding-top: 58px; }
    .step::before { content: counter(s); position: absolute; top: 20px; left: 20px; width: 30px; height: 30px; border-radius: 50%; background: var(--cloth); color: var(--cloth-ink); display: grid; place-items: center; font-weight: 800; font-size: 15px; }
    .step h3 { margin: 0 0 4px; font-size: 18px; }
    .step p { margin: 0; color: var(--muted); }

    .staff { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 20px; align-items: center; background: var(--panel); border: 0; }
    @media (max-width: 700px) { .staff { grid-template-columns: minmax(0, 1fr); } }
    .staff .mini { display: flex; flex-wrap: wrap; gap: 8px 22px; margin-top: 6px; }
    .staff .mini b { font-size: 22px; font-variant-numeric: tabular-nums; }
    .staff .mini .hot b { color: var(--warn); }
    .staff .acts { display: flex; flex-wrap: wrap; gap: 10px; }
</style>
@endpush

@section('content')
<section class="home-hero">
    <div class="in">
        <div class="txt">
            <h1>Grāmatas visai <em>pilsētai</em></h1>
            <p>Pārbaudi, vai grāmata ir pieejama, un uzzini, kurā filiālē to var paņemt. {{ $kopa['filiales'] }} filiāles, viens katalogs.</p>
            <form method="get" action="{{ route('katalogs') }}" class="search" role="search">
                <input name="q" placeholder="Grāmatas nosaukums vai autors" aria-label="Meklēt katalogā">
                <button>Meklēt</button>
            </form>
            <p class="links"><a href="{{ route('katalogs') }}">Pārlūkot visu katalogu →</a></p>
        </div>
        @include('partials.plaukts', ['eksemplari' => $plaukts])
    </div>
</section>

<div class="home-stats">
    <div class="stat"><b>{{ $kopa['gramatas'] }}</b><span>grāmatu nosaukumi</span></div>
    <div class="stat"><b>{{ $kopa['eksemplari'] }}</b><span>eksemplāri</span></div>
    <div class="stat"><b style="color:var(--ok)">{{ $kopa['pieejami'] }}</b><span>pieejami šobrīd</span></div>
    <div class="stat"><b>{{ $kopa['filiales'] }}</b><span>filiāles</span></div>
</div>

@auth
    <section class="sec">
        <div class="card staff">
            <div>
                <h2 style="margin:0">Sveiks, {{ auth()->user()->name }}!</h2>
                <div class="mini">
                    <span><b>{{ $darbs['izsniegti'] }}</b> <span class="muted">izsniegtas</span></span>
                    <span @class(['hot' => $darbs['kavetie']])><b>{{ $darbs['kavetie'] }}</b> <span class="muted">ilgāk par 30 d.</span></span>
                    <span><b>{{ $darbs['sodien'] }}</b> <span class="muted">izsniegtas šodien</span></span>
                    <span><b>{{ $darbs['lasitaji'] }}</b> <span class="muted">lasītāji</span></span>
                </div>
            </div>
            <div class="acts">
                <a class="btn" href="{{ route('izsniegumi') }}">Izsniegt grāmatu</a>
                <a class="btn line" href="{{ route('lasitaji') }}">Lasītāji</a>
            </div>
        </div>
    </section>
@endauth

@if ($jaunakas->isNotEmpty())
    <section class="sec">
        <div class="sec-head">
            <h2>Jaunākās grāmatas</h2>
            <a href="{{ route('katalogs') }}">Viss katalogs →</a>
        </div>
        <div class="new-books">
            @foreach ($jaunakas as $g)
                @php([$fons, $teksts] = \App\Support\Krasas::gramatai($g->id))
                @php($pieejami = $g->eksemplari->whereNull('aktivaisIzsniegums')->count())
                <a class="card nb" href="{{ route('katalogs', ['q' => $g->nosaukums]) }}">
                    <div class="cover" style="background: {{ $fons }}; color: {{ $teksts }}">
                        <b>{{ $g->nosaukums }}</b>
                        <span>{{ $g->autors }}@if ($g->gads) · {{ $g->gads }}@endif</span>
                    </div>
                    <span @class(['tag', 'ok' => $pieejami, 'out' => ! $pieejami]) style="align-self:flex-start">
                        {{ $pieejami ? "Pieejami $pieejami no {$g->eksemplari->count()}" : 'Visi izsniegti' }}
                    </span>
                </a>
            @endforeach
        </div>
    </section>
@endif

<section class="sec">
    <div class="sec-head">
        <h2>Mūsu filiāles</h2>
    </div>
    <div class="branches">
        @foreach ($filiales as $f)
            @php($proc = $f->eksemplari_count ? round($f->pieejami_count / $f->eksemplari_count * 100) : 0)
            <div class="card branch">
                <h3>{{ $f->nosaukums }}</h3>
                <p class="addr">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                    {{ $f->atrasanas_vieta }}
                </p>
                <div class="meter" role="img" aria-label="{{ $proc }}% eksemplāru pieejami"><i style="width: {{ $proc }}%"></i></div>
                <span class="small muted">{{ $f->pieejami_count }} no {{ $f->eksemplari_count }} eksemplāriem plauktā</span>
            </div>
        @endforeach
    </div>
</section>

<section class="sec">
    <div class="sec-head">
        <h2>Kā paņemt grāmatu</h2>
    </div>
    <div class="steps">
        <div class="card step">
            <h3>Atrodi katalogā</h3>
            <p>Meklē pēc nosaukuma vai autora un apskaties, kurā filiālē grāmata ir pieejama.</p>
        </div>
        <div class="card step">
            <h3>Nāc uz filiāli</h3>
            <p>Bibliotekārs izsniegs grāmatu un piefiksēs to tavā lasītāja kontā.</p>
        </div>
        <div class="card step">
            <h3>Atdod 30 dienu laikā</h3>
            <p>Atnes grāmatu atpakaļ, un bibliotekārs atzīmēs, ka tā ir atgriezta.</p>
        </div>
    </div>
</section>
@endsection
