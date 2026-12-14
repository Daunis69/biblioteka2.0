@extends('layouts.app')
@section('title', 'Katalogs')

@push('head')
<style>
    .hero { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr); gap: 32px; align-items: end; margin-bottom: 32px; }
    @media (max-width: 900px) { .hero { grid-template-columns: minmax(0, 1fr); } }
    .search { display: flex; gap: 10px; margin-top: 8px; }
    .search input { min-height: 54px; font-size: 18px; padding-inline: 16px; border-width: 2px; }
    .search button { min-height: 54px; padding-inline: 24px; }
    .books { display: grid; gap: 14px; }
    .book { display: grid; grid-template-columns: 64px minmax(0, 1fr); gap: 18px; align-items: start; padding: 18px; }
    .cover { height: 88px; border-radius: 4px 8px 8px 4px; color: #fff; display: grid; place-items: center; font-weight: 800; font-size: 22px; font-stretch: 125%; box-shadow: inset 6px 0 0 rgb(0 0 0 / .2), var(--shadow); }
    .book h3 { margin: 0; font-size: 19px; line-height: 1.25; }
    .book .meta { color: var(--muted); font-size: 15px; margin: 2px 0 10px; }
    .copies { display: flex; flex-wrap: wrap; gap: 6px; }
    .avail { font-weight: 600; font-size: 14px; }
</style>
@endpush

@section('content')
{{-- Tās pašas krāsas kā plauktā, lai vāks sakrīt ar muguriņu --}}
@php($krasas = [['#1f4fb3', '#fff'], ['#d39a2c', '#2a1606'], ['#2b2a33', '#fff'], ['#8c3b5a', '#fff'],
                ['#2f6466', '#fff'], ['#c4552d', '#fff'], ['#3d3f8f', '#fff'], ['#ece0cc', '#3b0d14']])

<section class="hero">
    <div>
        <h1>Atrodi grāmatu</h1>
        <p class="lead" style="margin-bottom:12px">{{ $kopa['gramatas'] }} nosaukumi, {{ $kopa['eksemplari'] }} eksemplāri {{ $kopa['filiales'] }} filiālēs. Meklē pēc nosaukuma vai autora.</p>
        <form method="get" action="{{ route('katalogs') }}" class="search" role="search">
            <input id="q" name="q" value="{{ $q }}" placeholder="Piemēram, Lāčplēsis vai Brigadere" aria-label="Meklēt katalogā" autofocus>
            <button>Meklēt</button>
        </form>
        @if ($q !== '')
            <p class="small" style="margin:10px 0 0">Atrastas {{ $gramatas->count() }} grāmatas pēc “{{ $q }}”. <a href="{{ route('katalogs') }}">Rādīt visas</a></p>
        @endif
    </div>
    @include('partials.plaukts', ['eksemplari' => $plaukts])
</section>

<div @class(['grid' => auth()->check()])>
    <section>
        <div class="books" @guest style="grid-template-columns: repeat(auto-fill, minmax(min(100%, 380px), 1fr))" @endguest>
            @forelse ($gramatas as $g)
                @php($pieejami = $g->eksemplari->whereNull('aktivaisIzsniegums')->count())
                <article class="card book">
                    <div class="cover" style="background: {{ $krasas[$g->id % count($krasas)][0] }}; color: {{ $krasas[$g->id % count($krasas)][1] }}" aria-hidden="true">{{ mb_strtoupper(mb_substr($g->nosaukums, 0, 1)) }}</div>
                    <div>
                        <h3>{{ $g->nosaukums }}</h3>
                        <div class="meta">{{ $g->autors }}@if ($g->gads) · {{ $g->gads }}@endif</div>
                        <p class="avail" style="margin:0 0 8px;color:{{ $pieejami ? 'var(--ok)' : 'var(--warn)' }}">
                            {{ $pieejami ? "Pieejami $pieejami no {$g->eksemplari->count()}" : 'Visi eksemplāri izsniegti' }}
                        </p>
                        <div class="copies">
                            @foreach ($g->eksemplari as $e)
                                @if ($e->aktivaisIzsniegums)
                                    <span class="tag out">#{{ $e->id }} {{ $e->filiale->nosaukums }} · izsniegts{{ auth()->check() ? ' '.$e->aktivaisIzsniegums->lasitajs->pilns_vards : '' }}</span>
                                @else
                                    <span class="tag ok">#{{ $e->id }} {{ $e->filiale->nosaukums }}</span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </article>
            @empty
                <div class="card empty">
                    <p style="font-size:18px;margin:0 0 6px"><b>Nekas netika atrasts</b></p>
                    <p style="margin:0">Pamēģini īsāku vārdu vai autora uzvārdu.</p>
                </div>
            @endforelse
        </div>
    </section>

    @auth
        <aside class="card">
            <h2>Jauna grāmata</h2>
            <form method="post" action="{{ route('gramatas.store') }}">
                @csrf
                <label for="nosaukums">Nosaukums</label>
                <input id="nosaukums" name="nosaukums" value="{{ old('nosaukums') }}" required maxlength="200">
                <label for="autors">Autors</label>
                <input id="autors" name="autors" value="{{ old('autors') }}" required maxlength="100">
                <div class="row">
                    <div>
                        <label for="gads">Gads</label>
                        <input id="gads" name="gads" type="number" value="{{ old('gads') }}" min="1000" max="2100">
                    </div>
                    <div>
                        <label for="skaits">Eksemplāri</label>
                        <input id="skaits" name="skaits" type="number" value="{{ old('skaits', 1) }}" min="1" max="50" required>
                    </div>
                </div>
                <label for="g-filiale">Filiāle</label>
                <select id="g-filiale" name="filiales_id" required>
                    @foreach ($visasFiliales as $f)
                        <option value="{{ $f->id }}" @selected(old('filiales_id', session('filiale_id')) == $f->id)>{{ $f->nosaukums }}</option>
                    @endforeach
                </select>
                <button class="wide">Pievienot grāmatu</button>
            </form>
        </aside>
    @endauth
</div>
@endsection
