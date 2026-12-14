@extends('layouts.app')
@section('title', 'Eksemplāri un filiāles')

@section('content')
@php($maks = max(1, $filiales->max('eksemplari_count')))
<h1>Eksemplāri un filiāles</h1>
<p class="lead">Katrs eksemplārs pieder vienai filiālei. Pārvietojot to, tiek saglabāts pārvietojuma ieraksts, un izsniegšanas vēsture paliek nemainīga.</p>

<div class="card" style="margin-bottom:28px">
    <h2>Eksemplāri pa filiālēm</h2>
    @foreach ($filiales as $f)
        <div style="display:grid;grid-template-columns:minmax(0,200px) minmax(0,1fr) 3ch;gap:14px;align-items:center;margin-top:10px">
            <div><b>{{ $f->nosaukums }}</b><br><span class="muted small">{{ $f->atrasanas_vieta }}</span></div>
            <div style="background:var(--panel);border-radius:99px;height:14px;overflow:hidden">
                <div style="width:{{ round($f->eksemplari_count / $maks * 100) }}%;height:100%;background:var(--cloth);border-radius:99px"></div>
            </div>
            <b class="num" style="text-align:right">{{ $f->eksemplari_count }}</b>
        </div>
    @endforeach
</div>

<div class="grid">
    <section>
        <h2>Eksemplāri{{ session('filiale_id') ? ' · '.$filiales->firstWhere('id', session('filiale_id'))?->nosaukums : '' }}</h2>
        <div class="card" style="padding:8px 12px">
            <div class="scroll">
                <table class="stack">
                    <thead><tr><th>Nr.</th><th>Grāmata</th><th>Filiāle</th><th>Statuss</th><th>Pārvietot uz</th></tr></thead>
                    <tbody>
                    @forelse ($eksemplari as $e)
                        <tr>
                            <td><a href="{{ route('vesture', ['eksemplars' => $e->id]) }}" title="Eksemplāra vēsture">#{{ $e->id }}</a></td>
                            <td><b>{{ $e->gramata->nosaukums }}</b></td>
                            <td>{{ $e->filiale->nosaukums }}</td>
                            <td>
                                @if ($e->aktivaisIzsniegums)
                                    <span class="tag out">izsniegts</span>
                                @else
                                    <span class="tag ok">plauktā</span>
                                @endif
                            </td>
                            <td>
                                @if ($e->aktivaisIzsniegums)
                                    <span class="muted small">Vispirms jāpieņem atpakaļ</span>
                                @else
                                    <form method="post" action="{{ route('eksemplari.parvietot', $e) }}">
                                        @csrf
                                        <select name="uz_filiali_id" aria-label="Mērķa filiāle eksemplāram #{{ $e->id }}">
                                            @foreach ($filiales->where('id', '!=', $e->filiales_id) as $f)
                                                <option value="{{ $f->id }}">{{ $f->nosaukums }}</option>
                                            @endforeach
                                        </select>
                                        <button class="line">Pārvietot</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">Šajā filiālē nav eksemplāru.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <aside class="card">
        <h2>Jauna filiāle</h2>
        <form method="post" action="{{ route('filiales.store') }}">
            @csrf
            <label for="f-nosaukums">Nosaukums</label>
            <input id="f-nosaukums" name="nosaukums" required maxlength="200" placeholder="Piemēram, Austrumu filiāle">
            <label for="f-vieta">Atrašanās vieta</label>
            <input id="f-vieta" name="atrasanas_vieta" required maxlength="200" placeholder="Iela, numurs">
            <button class="wide">Pievienot filiāli</button>
        </form>
    </aside>
</div>
@endsection
