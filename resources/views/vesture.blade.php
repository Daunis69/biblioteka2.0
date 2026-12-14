@extends('layouts.app')
@section('title', 'Vēsture un pārbaude')

@section('content')
<h1>Vēsture un pārbaude</h1>
<p class="lead">Izsniegumu un pārvietojumu vēsture, kā arī pierādījums, ka pēc filiāļu migrācijas visi vecie ieraksti ir saglabājušies.</p>

@if ($parbaude)
    @php($visiOk = collect($parbaude)->every('ok'))
    <section class="card" style="margin-bottom:32px">
        <div style="display:flex;flex-wrap:wrap;gap:8px 16px;align-items:center;justify-content:space-between">
            <h2 style="margin:0">Migrācijas pārbaude</h2>
            <span class="tag {{ $visiOk ? 'ok' : 'out' }}" style="font-size:14px">{{ $visiOk ? 'Visi testi izpildīti' : 'Ir kļūdas' }}</span>
        </div>
        <div class="scroll" style="margin-top:8px">
            <table class="stack">
                <thead><tr><th>Tests</th><th>Gaidīts</th><th>Rezultāts</th><th>Statuss</th></tr></thead>
                <tbody>
                @foreach ($parbaude as $t)
                    <tr>
                        <td>{{ $t['nosaukums'] }}</td>
                        <td class="num">{{ $t['gaidits'] }}</td>
                        <td class="num"><b>{{ $t['rezultats'] }}</b></td>
                        <td><span class="tag {{ $t['ok'] ? 'ok' : 'out' }}">{{ $t['ok'] ? 'OK' : 'Kļūda' }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <p class="muted small" style="margin:12px 0 0">Salīdzina ar rezerves kopijām <code>eksemplari_backup</code> un <code>izsniegumi_backup</code>, kas izveidotas pirms migrācijas.</p>
    </section>
@endif

<form method="get" action="{{ route('vesture') }}" class="row" style="margin-bottom:8px">
    <div style="max-width:260px">
        <label for="eksemplars" style="margin-top:0">Rādīt tikai eksemplāru Nr.</label>
        <input id="eksemplars" name="eksemplars" type="number" min="1" value="{{ $eks }}">
    </div>
    <button>Filtrēt</button>
    @if ($eks)
        <a class="btn line" href="{{ route('vesture') }}">Rādīt visus</a>
    @endif
</form>

<h2 style="margin-top:24px">Izsniegumi</h2>
<div class="card" style="padding:8px 12px">
    <div class="scroll">
        <table class="stack">
            <thead><tr><th>Lasītājs</th><th>Grāmata</th><th>Filiāle tagad</th><th>Izsniegts</th><th>Atgriezts</th></tr></thead>
            <tbody>
            @forelse ($izsniegumi as $i)
                <tr>
                    <td><b>{{ $i->lasitajs->pilns_vards }}</b></td>
                    <td>{{ $i->eksemplars->gramata->nosaukums }} <span class="muted">#{{ $i->eksemplara_id }}</span></td>
                    <td>{{ $i->eksemplars->filiale->nosaukums }}</td>
                    <td class="num">{{ $i->izsniegts->format('d.m.Y') }}</td>
                    <td class="num">@if ($i->atgriezts){{ $i->atgriezts->format('d.m.Y') }}@else<span class="tag out">vēl nav</span>@endif</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Nav izsniegumu.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<h2 style="margin-top:32px">Pārvietojumi starp filiālēm</h2>
<div class="card" style="padding:8px 12px">
    <div class="scroll">
        <table class="stack">
            <thead><tr><th>Datums</th><th>Grāmata</th><th>No</th><th>Uz</th></tr></thead>
            <tbody>
            @forelse ($parvietojumi as $p)
                <tr>
                    <td class="num">{{ $p->datums->format('d.m.Y') }}</td>
                    <td>{{ $p->eksemplars->gramata->nosaukums }} <span class="muted">#{{ $p->eksemplara_id }}</span></td>
                    <td>@if ($p->noFiliales){{ $p->noFiliales->nosaukums }}@else<span class="muted">sākotnējā novietošana</span>@endif</td>
                    <td><b>{{ $p->uzFiliali->nosaukums }}</b></td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">Nav pārvietojumu.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
