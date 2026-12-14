@php
    // Viena muguriņa katrai grāmatai (nevis katram eksemplāram), lai plauktā nav desmitiem vienādu grāmatu.
    // Ja visi grāmatas eksemplāri ir izsniegti, muguriņa ir izbalējusi.
    $gramatas = $eksemplari->groupBy('gramatas_id')->map(fn ($kopijas) => (object) [
        'gramata' => $kopijas->first()->gramata,
        'kopa' => $kopijas->count(),
        'pieejami' => $kopijas->whereNull('aktivaisIzsniegums')->count(),
    ])->values();

    // Karuselim viena kopa jābūt platākai par ekrānu, tāpēc maz grāmatu gadījumā tās atkārto
    $rinda = $gramatas;
    while ($rinda->isNotEmpty() && $rinda->count() < 36) {
        $rinda = $rinda->concat($gramatas);
    }
    $ilgums = max(30, $rinda->count() * 1.8); // sekundes vienam pilnam aplim
@endphp
<div class="bookshelf">
    <div class="shelf" role="img" aria-label="Grāmatu plaukts: {{ $gramatas->count() }} grāmatas, izbalējušās šobrīd visas ir izsniegtas">
        <div class="shelf-track" style="animation-duration: {{ $ilgums }}s">
            @foreach ([false, true] as $kopija)
                @foreach ($rinda as $b)
                    @php([$fons, $teksts] = \App\Support\Krasas::gramatai($b->gramata->id))
                    @php($h = crc32($b->gramata->nosaukums))
                    <span @class(['spine', 'out' => ! $b->pieejami])
                          @if ($kopija) aria-hidden="true" @endif
                          style="height: {{ 138 + $h % 44 }}px; width: {{ 38 + $h % 4 * 4 }}px; --c0: {{ $fons }}; color: {{ $teksts }}"
                          title="{{ $b->gramata->nosaukums }} · {{ $b->gramata->autors }} · pieejami {{ $b->pieejami }} no {{ $b->kopa }}"><i class="top"></i><i class="side l"></i><i class="side r"></i><b>{{ $b->gramata->nosaukums }}</b></span>
                @endforeach
            @endforeach
        </div>
    </div>
    <div class="plank" aria-hidden="true"></div>
</div>
