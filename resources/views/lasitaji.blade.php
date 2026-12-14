@extends('layouts.app')
@section('title', 'Lasītāji')

@section('content')
<h1>Lasītāji</h1>
<p class="lead">Reģistrēto lasītāju saraksts ar viņu pašreizējiem un visiem izsniegumiem.</p>

<div class="grid">
    <section>
        <form method="get" action="{{ route('lasitaji') }}" class="row" role="search" style="margin-bottom:16px">
            <div>
                <label for="q" style="margin-top:0">Meklēt lasītāju</label>
                <input id="q" name="q" value="{{ $q }}" placeholder="Vārds, uzvārds vai e-pasts">
            </div>
            <button>Meklēt</button>
            @if ($q !== '')
                <a class="btn line" href="{{ route('lasitaji') }}">Notīrīt</a>
            @endif
        </form>

        <div class="card" style="padding:8px 12px">
            <div class="scroll">
                <table class="stack">
                    <thead><tr><th>Lasītājs</th><th>E-pasts</th><th>Tagad izsniegtas</th><th>Kopā</th></tr></thead>
                    <tbody>
                    @forelse ($lasitaji as $l)
                        <tr>
                            <td><b>{{ $l->pilns_vards }}</b> <span class="muted small">Nr. {{ $l->id }}</span></td>
                            <td>{{ $l->epasts ?? '—' }}</td>
                            <td>@if ($l->aktivie_count)<span class="tag out">{{ $l->aktivie_count }}</span>@else<span class="muted">0</span>@endif</td>
                            <td class="num">{{ $l->izsniegumi_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Neviens lasītājs netika atrasts.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <aside class="card">
        <h2>Jauns lasītājs</h2>
        <form method="post" action="{{ route('lasitaji.store') }}">
            @csrf
            <label for="vards">Vārds</label>
            <input id="vards" name="vards" value="{{ old('vards') }}" required maxlength="50">
            <label for="uzvards">Uzvārds</label>
            <input id="uzvards" name="uzvards" value="{{ old('uzvards') }}" required maxlength="50">
            <label for="epasts">E-pasts <span class="muted" style="font-weight:400">(nav obligāts)</span></label>
            <input id="epasts" name="epasts" type="email" value="{{ old('epasts') }}" maxlength="100">
            <button class="wide">Pievienot lasītāju</button>
        </form>
    </aside>
</div>
@endsection
