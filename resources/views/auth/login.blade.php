@extends('layouts.app')
@section('title', 'Darbinieku ieeja')

@push('head')
<style>
    .login { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 440px); border-radius: 18px; overflow: hidden; box-shadow: var(--shadow); border: 1px solid var(--line); max-width: 1000px; margin: 8px auto 0; }
    @media (max-width: 800px) { .login { grid-template-columns: minmax(0, 1fr); } .login .art { display: none; } }
    .art { background: var(--cloth); color: var(--cloth-ink); padding: 40px 36px 0; display: flex; flex-direction: column; justify-content: space-between; gap: 32px; }
    .art h1 { color: var(--cloth-ink); }
    .art p { opacity: .85; margin: 0; max-width: 40ch; }
    .art ul { margin: 18px 0 0; padding: 0; list-style: none; display: grid; gap: 8px; }
    .art li::before { content: "—  "; color: var(--gold); }
    .art .shelf { margin-inline: -36px; padding-inline: 36px; border-bottom-color: #3a0c14; }
    .art .spine.out { color: var(--cloth-ink) !important; }
    .art h1 { margin-bottom: 18px; }
    .form { background: var(--card); padding: 40px 36px; }
    .form h2 { font-size: 26px; }
</style>
@endpush

@section('content')
<div class="login">
    <div class="art">
        <div>
            <h1>Darbinieku ieeja</h1>
            <p>Pēc pieteikšanās vari:</p>
            <ul>
                <li>izsniegt un pieņemt grāmatas</li>
                <li>pārvaldīt lasītājus un eksemplārus</li>
                <li>pārvietot eksemplārus starp filiālēm</li>
                <li>skatīt vēsturi un migrācijas pārbaudi</li>
            </ul>
        </div>
        @include('partials.plaukts', ['eksemplari' => $plaukts])
    </div>
    <div class="form">
        <h2>Pieteikties</h2>
        <p class="muted small" style="margin:0 0 8px">Katalogs ir pieejams visiem, pārējās sadaļas tikai darbiniekiem.</p>
        <form method="post" action="{{ route('login.store') }}">
            @csrf
            <label for="email">E-pasts</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            <label for="password">Parole</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('email') <div class="err" role="alert">{{ $message }}</div> @enderror
            <label class="check" style="margin-top:16px"><input type="checkbox" name="atcereties" value="1"> Atcerēties mani</label>
            <button class="wide">Ienākt</button>
        </form>
        <p class="small" style="margin:20px 0 0"><a href="{{ route('katalogs') }}">← Atpakaļ uz katalogu</a></p>
    </div>
</div>
@endsection
