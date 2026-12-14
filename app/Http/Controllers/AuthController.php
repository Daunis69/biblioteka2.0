<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function forma()
    {
        $plaukts = \App\Models\Eksemplars::with(['gramata', 'aktivaisIzsniegums'])->orderBy('id')->limit(300)->get();

        return view('auth.login', compact('plaukts'));
    }

    public function ienakt(Request $request)
    {
        $dati = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Ne vairāk kā 5 neveiksmīgi mēģinājumi minūtē no viena e-pasta un IP
        $atslega = 'login:'.Str::lower($dati['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($atslega, 5)) {
            $sek = RateLimiter::availableIn($atslega);

            return back()
                ->withErrors(['email' => "Pārāk daudz mēģinājumu. Mēģini vēlreiz pēc $sek sekundēm."])
                ->onlyInput('email');
        }

        if (! Auth::attempt($dati, $request->boolean('atcereties'))) {
            RateLimiter::hit($atslega, 60);

            return back()
                ->withErrors(['email' => 'Nepareizs e-pasts vai parole.'])
                ->onlyInput('email');
        }

        RateLimiter::clear($atslega);
        $request->session()->regenerate();

        return redirect()->intended(route('izsniegumi'))
            ->with('ok', 'Sveiks, '.Auth::user()->name.'!');
    }

    public function iziet(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('katalogs')->with('ok', 'Tu esi izgājis no sistēmas.');
    }
}
