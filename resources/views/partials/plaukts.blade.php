@php
    // [fons, teksts] katrai grāmatai; izsniegtie eksemplāri plauktā ir tukša vieta
    $krasas = [['#1f4fb3', '#fff'], ['#d39a2c', '#2a1606'], ['#2b2a33', '#fff'], ['#8c3b5a', '#fff'],
               ['#2f6466', '#fff'], ['#c4552d', '#fff'], ['#3d3f8f', '#fff'], ['#ece0cc', '#3b0d14']];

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
                @php([$fons, $teksts] = $krasas[$e->gramatas_id % count($krasas)])
                @php($h = crc32($e->gramata->nosaukums))
                <span @class(['spine', 'out' => $e->aktivaisIzsniegums])
                      @if ($kopija) aria-hidden="true" @endif
                      style="height: {{ 130 + $h % 45 }}px; width: {{ 36 + $h % 10 }}px; background: {{ $fons }}; color: {{ $teksts }}"
                      title="#{{ $e->id }} {{ $e->gramata->nosaukums }}{{ $e->aktivaisIzsniegums ? ' (izsniegts)' : '' }}">{{ $e->gramata->nosaukums }}</span>
            @endforeach
        @endforeach
    </div>
</div>
