@extends('layouts.app')
@section('title', 'Izsniegšana')

@section('content')
@php($kavetie = $aktivie->filter(fn ($i) => $i->izsniegts->diffInDays(today()) > 30)->count())
<h1>Izsniegšana</h1>
<p class="lead">Izsniedz grāmatu lasītājam vai pieņem atpakaļ. Ilgāk par 30 dienām izsniegtās ir iezīmētas sarkanā krāsā.</p>

<div class="stats">
    <div class="stat"><b>{{ $aktivie->count() }}</b><span>izsniegtas tagad</span></div>
    <div @class(['stat', 'hot' => $kavetie])><b>{{ $kavetie }}</b><span>ilgāk par 30 dienām</span></div>
    <div class="stat"><b>{{ $pieejamie->count() }}</b><span>pieejami izsniegšanai</span></div>
</div>

<div class="grid">
    <section class="card" style="padding:8px 12px">
        <div class="scroll">
            <table class="stack">
                <thead><tr><th>Lasītājs</th><th>Grāmata</th><th>Filiāle</th><th>Izsniegts</th><th></th></tr></thead>
                <tbody>
                @forelse ($aktivie as $i)
                    @php($dienas = (int) $i->izsniegts->diffInDays(today()))
                    <tr>
                        <td><b>{{ $i->lasitajs->pilns_vards }}</b></td>
                        <td>{{ $i->eksemplars->gramata->nosaukums }} <span class="muted">#{{ $i->eksemplara_id }}</span></td>
                        <td>{{ $i->eksemplars->filiale->nosaukums }}</td>
                        <td @class(['num', 'late' => $dienas > 30])>{{ $i->izsniegts->format('d.m.Y') }}<br><span class="small {{ $dienas > 30 ? '' : 'muted' }}">pirms {{ $dienas }} d.</span></td>
                        <td style="text-align:right">
                            <form method="post" action="{{ route('izsniegumi.atgriezt', $i) }}" style="justify-content:flex-end">
                                @csrf @method('patch')
                                <button class="line" title="Atzīmēt, ka grāmata ir atgriezta">Pieņemt</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Šobrīd nav izsniegtu grāmatu.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <aside class="card">
        <h2>Izsniegt grāmatu</h2>
        <form method="post" action="{{ route('izsniegumi.store') }}">
            @csrf
            <label for="eksemplara_id">Eksemplārs</label>
            <select id="eksemplara_id" name="eksemplara_id" required>
                <option value="">Izvēlies eksemplāru…</option>
                @foreach ($pieejamie as $e)
                    <option value="{{ $e->id }}" @selected(old('eksemplara_id') == $e->id)>#{{ $e->id }} {{ $e->gramata->nosaukums }} · {{ $e->filiale->nosaukums }}</option>
                @endforeach
            </select>
            <label for="lasitaja_id">Lasītājs</label>
            <select id="lasitaja_id" name="lasitaja_id" required>
                <option value="">Izvēlies lasītāju…</option>
                @foreach ($lasitaji as $l)
                    <option value="{{ $l->id }}" @selected(old('lasitaja_id') == $l->id)>{{ $l->uzvards }}, {{ $l->vards }}</option>
                @endforeach
            </select>
            <label for="izsniegts">Datums</label>
            <input id="izsniegts" name="izsniegts" type="date" value="{{ old('izsniegts', today()->toDateString()) }}" max="{{ today()->toDateString() }}" required>
            <button class="wide">Izsniegt</button>
        </form>
        <p class="muted small" style="margin:16px 0 0">Ja divi darbinieki vienlaikus izsniedz vienu eksemplāru, otrs saņems paziņojumu, ka tas jau ir izsniegts.</p>
    </aside>
</div>
@endsection
