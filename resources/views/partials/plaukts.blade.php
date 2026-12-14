@php
    // Izsniegtie eksemplāri plauktā ir tukša vieta.
    // Karuselim viena kopa jābūt platākai par ekrānu, tāpēc maz grāmatu gadījumā tās atkārto
    $kopa = $eksemplari->values();
    while ($kopa->isNotEmpty() && $kopa->count() < 40) {
        $kopa = $kopa->concat($eksemplari);
    }
    $ilgums = max(20, $kopa->count() * 1.6); // sekundes vienam pilnam aplim
@endphp
<div class="shelf" role="img" aria-label="Grāmatu plaukts: {{ $eksemplari->count() }} eksemplāri, tukšās vietas ir izsniegtās grāmatas">
    <div class="shelf-track" style="animation-duration: {{ $ilgums }}s">
        @foreach ([false, true] as $kopija)
            @foreach ($kopa as $e)
                @php([$fons, $teksts] = \App\Support\Krasas::gramatai($e->gramatas_id))
                @php($h = crc32($e->gramata->nosaukums))
                <span @class(['spine', 'out' => $e->aktivaisIzsniegums])
                      @if ($kopija) aria-hidden="true" @endif
                      style="height: {{ 130 + $h % 45 }}px; width: {{ 36 + $h % 10 }}px; background: {{ $fons }}; color: {{ $teksts }}"
                      title="#{{ $e->id }} {{ $e->gramata->nosaukums }}{{ $e->aktivaisIzsniegums ? ' (izsniegts)' : '' }}">{{ $e->gramata->nosaukums }}</span>
            @endforeach
        @endforeach
    </div>
</div>
