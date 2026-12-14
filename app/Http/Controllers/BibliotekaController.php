<?php

namespace App\Http\Controllers;

use App\Models\Eksemplars;
use App\Models\Filiale;
use App\Models\Gramata;
use App\Models\Izsniegums;
use App\Models\Lasitajs;
use App\Models\Parvietojums;
use App\Support\MigracijasParbaude;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BibliotekaController extends Controller
{
    /** Darbinieka izvēlētā filiāle (null = visas). */
    private function filialeId(): ?int
    {
        return session('filiale_id');
    }

    public function izveletiesFiliali(Request $request)
    {
        $id = $request->validate(['filiales_id' => 'nullable|exists:filiales,id'])['filiales_id'] ?? null;
        session(['filiale_id' => $id ? (int) $id : null]);

        return back();
    }

    // ---------- Sākumlapa ----------

    public function sakums()
    {
        $kopa = [
            'gramatas' => Gramata::count(),
            'eksemplari' => Eksemplars::count(),
            'pieejami' => Eksemplars::doesntHave('aktivaisIzsniegums')->count(),
            'filiales' => Filiale::count(),
        ];

        // Jaunākās grāmatas katalogā
        $jaunakas = Gramata::with('eksemplari.aktivaisIzsniegums')->orderByDesc('id')->limit(4)->get();

        // Filiāles ar eksemplāru skaitu un to, cik šobrīd ir plauktā
        $filiales = Filiale::orderBy('id')
            ->withCount([
                'eksemplari',
                'eksemplari as pieejami_count' => fn ($q) => $q->doesntHave('aktivaisIzsniegums'),
            ])->get();

        // Darbiniekam: šodienas darba kopsavilkums
        $darbs = null;
        if (auth()->check()) {
            $aktivie = Izsniegums::whereNull('atgriezts');
            $darbs = [
                'izsniegti' => (clone $aktivie)->count(),
                'kavetie' => (clone $aktivie)->where('izsniegts', '<', today()->subDays(30)->toDateString())->count(),
                'sodien' => Izsniegums::where('izsniegts', today()->toDateString())->count(),
                'lasitaji' => Lasitajs::count(),
            ];
        }

        $plaukts = Eksemplars::with(['gramata', 'aktivaisIzsniegums'])->orderBy('id')->limit(300)->get();

        return view('sakums', compact('kopa', 'jaunakas', 'filiales', 'darbs', 'plaukts'));
    }

    // ---------- Katalogs ----------

    public function katalogs(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $gramatas = Gramata::query()
            ->when($q !== '', fn ($sql) => $sql->where(fn ($w) => $w
                ->where('nosaukums', 'like', "%$q%")
                ->orWhere('autors', 'like', "%$q%")))
            ->with(['eksemplari.filiale', 'eksemplari.aktivaisIzsniegums.lasitajs'])
            ->orderBy('nosaukums')
            ->get();

        $kopa = [
            'gramatas' => Gramata::count(),
            'eksemplari' => Eksemplars::count(),
            'izsniegti' => Izsniegums::whereNull('atgriezts')->count(),
            'filiales' => Filiale::count(),
        ];

        return view('katalogs', compact('gramatas', 'q', 'kopa'));
    }

    public function gramataSaglabat(Request $request)
    {
        $dati = $request->validate([
            'nosaukums' => 'required|string|max:200',
            'autors' => 'required|string|max:100',
            'gads' => 'nullable|integer|between:1000,2100',
            'skaits' => 'required|integer|between:1,50',
            'filiales_id' => 'required|exists:filiales,id',
        ]);

        DB::transaction(function () use ($dati) {
            $gramata = Gramata::create($dati);
            for ($i = 0; $i < $dati['skaits']; $i++) {
                $eks = $gramata->eksemplari()->create(['filiales_id' => $dati['filiales_id']]);
                Parvietojums::create([
                    'eksemplara_id' => $eks->id, 'no_filiales_id' => null,
                    'uz_filiali_id' => $dati['filiales_id'], 'datums' => today(),
                ]);
            }
        });

        return back()->with('ok', "Grāmata pievienota ({$dati['skaits']} eks.).");
    }

    // ---------- Izsniegšana ----------

    public function izsniegumi()
    {
        $aktivie = Izsniegums::whereNull('atgriezts')
            ->with(['lasitajs', 'eksemplars.gramata', 'eksemplars.filiale'])
            ->orderBy('izsniegts')
            ->get();

        $pieejamie = Eksemplars::with(['gramata', 'filiale'])
            ->whereDoesntHave('aktivaisIzsniegums')
            ->when($this->filialeId(), fn ($q, $f) => $q->where('filiales_id', $f))
            ->get()
            ->sortBy(fn ($e) => $e->gramata->nosaukums);

        $lasitaji = Lasitajs::orderBy('uzvards')->get();

        return view('izsniegumi', compact('aktivie', 'pieejamie', 'lasitaji'));
    }

    public function izsniegt(Request $request)
    {
        $dati = $request->validate([
            'eksemplara_id' => 'required|exists:eksemplari,id',
            'lasitaja_id' => 'required|exists:lasitaji,id',
            'izsniegts' => 'required|date|before_or_equal:today',
        ]);

        // Vairāki darbinieki strādā vienlaikus: eksemplāra rinda tiek bloķēta,
        // lai to pašu eksemplāru nevarētu izsniegt divreiz.
        $kluda = DB::transaction(function () use ($dati) {
            $eks = Eksemplars::lockForUpdate()->findOrFail($dati['eksemplara_id']);
            if ($eks->aktivaisIzsniegums()->exists()) {
                return 'Šis eksemplārs jau ir izsniegts.';
            }
            Izsniegums::create($dati + ['atgriezts' => null]);

            return null;
        });

        return $kluda
            ? back()->withErrors(['eksemplara_id' => $kluda])->withInput()
            : back()->with('ok', 'Grāmata izsniegta.');
    }

    public function atgriezt(Izsniegums $izsniegums)
    {
        if ($izsniegums->atgriezts) {
            return back()->withErrors(['atgriezt' => 'Šī grāmata jau ir atgriezta.']);
        }
        $izsniegums->update(['atgriezts' => today()]);

        return back()->with('ok', 'Grāmata atgriezta.');
    }

    // ---------- Lasītāji ----------

    public function lasitaji(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $lasitaji = Lasitajs::query()
            ->when($q !== '', fn ($sql) => $sql->where(fn ($w) => $w
                ->where('vards', 'like', "%$q%")
                ->orWhere('uzvards', 'like', "%$q%")
                ->orWhere('epasts', 'like', "%$q%")))
            ->withCount(['izsniegumi', 'izsniegumi as aktivie_count' => fn ($w) => $w->whereNull('atgriezts')])
            ->orderBy('uzvards')
            ->get();

        return view('lasitaji', compact('lasitaji', 'q'));
    }

    public function lasitajsSaglabat(Request $request)
    {
        $dati = $request->validate([
            'vards' => 'required|string|max:50',
            'uzvards' => 'required|string|max:50',
            'epasts' => 'nullable|email|max:100',
        ]);
        Lasitajs::create($dati);

        return back()->with('ok', 'Lasītājs pievienots.');
    }

    // ---------- Eksemplāri un filiāles ----------

    public function eksemplari()
    {
        $filiales = Filiale::withCount('eksemplari')->orderBy('id')->get();
        $eksemplari = Eksemplars::with(['gramata', 'filiale', 'aktivaisIzsniegums.lasitajs'])
            ->when($this->filialeId(), fn ($q, $f) => $q->where('filiales_id', $f))
            ->orderBy('id')
            ->get();

        return view('eksemplari', compact('filiales', 'eksemplari'));
    }

    public function parvietot(Request $request, Eksemplars $eksemplars)
    {
        $uz = (int) $request->validate(['uz_filiali_id' => 'required|exists:filiales,id'])['uz_filiali_id'];

        $kluda = DB::transaction(function () use ($eksemplars, $uz) {
            $eks = Eksemplars::lockForUpdate()->findOrFail($eksemplars->id);
            if ((int) $eks->filiales_id === $uz) {
                return 'Eksemplārs jau atrodas šajā filiālē.';
            }
            if ($eks->aktivaisIzsniegums()->exists()) {
                return 'Izsniegtu eksemplāru nevar pārvietot. Vispirms to jāatgriež.';
            }
            Parvietojums::create([
                'eksemplara_id' => $eks->id, 'no_filiales_id' => $eks->filiales_id,
                'uz_filiali_id' => $uz, 'datums' => today(),
            ]);
            $eks->update(['filiales_id' => $uz]);

            return null;
        });

        return $kluda
            ? back()->withErrors(['parvietot' => $kluda])
            : back()->with('ok', "Eksemplārs #{$eksemplars->id} pārvietots. Izsniegšanas vēsture saglabāta.");
    }

    public function filialeSaglabat(Request $request)
    {
        $dati = $request->validate([
            'nosaukums' => 'required|string|max:200',
            'atrasanas_vieta' => 'required|string|max:200',
        ]);
        Filiale::create($dati);

        return back()->with('ok', 'Filiāle pievienota.');
    }

    // ---------- Vēsture un pārbaude ----------

    public function vesture(Request $request)
    {
        $eks = $request->query('eksemplars');

        $izsniegumi = Izsniegums::with(['lasitajs', 'eksemplars.gramata', 'eksemplars.filiale'])
            ->when($eks, fn ($q) => $q->where('eksemplara_id', $eks))
            ->orderByDesc('izsniegts')->orderByDesc('id')
            ->get();

        $parvietojumi = Parvietojums::with(['eksemplars.gramata', 'noFiliales', 'uzFiliali'])
            ->when($eks, fn ($q) => $q->where('eksemplara_id', $eks))
            ->orderByDesc('datums')->orderByDesc('id')
            ->get();

        $parbaude = MigracijasParbaude::rezultati();

        return view('vesture', compact('izsniegumi', 'parvietojumi', 'parbaude', 'eks'));
    }
}
