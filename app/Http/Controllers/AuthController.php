<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Tek giriş noktası. siparis'teki AuthController ile aynı hesaplar (panel_hesaplar)
 * ve aynı oturum anahtarlarını kullanır; oturum bütün subdomainlerde geçerlidir.
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('is_admin') === true) {
            return redirect()->intended(route('portal'));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate(['password' => 'required|string']);
        $sifre = $request->password;

        if ($hesap = $this->hesapBul($sifre)) {
            return $this->oturumAc($request, (int) $hesap->id, $hesap->ad, $hesap->rol);
        }

        $storedHash = config('panel.admin_password_hash');
        $zirkonHash = config('panel.admin_zirkon_password_hash');

        if ($storedHash && Hash::check($sifre, $storedHash)) {
            return $this->oturumAc($request, null, 'Ofis', 'full');
        }
        if ($zirkonHash && Hash::check($sifre, $zirkonHash)) {
            return $this->oturumAc($request, null, 'Zirkon', 'zirkon');
        }

        return back()->withErrors(['password' => 'Hatalı şifre girdiniz.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function hesapBul(string $sifre)
    {
        try {
            $hesaplar = DB::table('panel_hesaplar')->where('aktif', true)->get();
        } catch (\Throwable $e) {
            return null;
        }

        foreach ($hesaplar as $h) {
            if (Hash::check($sifre, $h->sifre_hash)) {
                return $h;
            }
        }

        return null;
    }

    private function oturumAc(Request $request, ?int $hesapId, string $hesapAdi, string $rol)
    {
        $seviye = $rol === 'zirkon' ? 'zirkon' : 'full';

        // url.intended (başka subdomainden gelindiyse oranın adresi) regenerate'te korunur
        $request->session()->regenerate();
        $request->session()->put('is_admin', true);
        $request->session()->put('access_level', $seviye);
        $request->session()->put('hesap_rol', $rol);
        $request->session()->put('ust_yonetici', $rol === 'super');
        $request->session()->put('hesap_id', $hesapId);
        $request->session()->put('hesap_adi', $hesapAdi);
        $request->session()->put('giris_zamani', now()->timestamp);

        $this->logla($request, $hesapId, $hesapAdi, $rol);

        if ($seviye === 'zirkon') {
            $request->session()->forget('url.intended');
            return redirect()->away(rtrim(config('panel.siparis_url'), '/') . '/zirkon-hesap');
        }

        return redirect()->to($this->guvenliHedef($request->session()->pull('url.intended')));
    }

    /** Sadece https://*.dianorapanel.com adreslerine geri dön, aksi halde portal. */
    private function guvenliHedef(?string $url): string
    {
        $host = $url ? parse_url($url, PHP_URL_HOST) : null;
        if ($host && ($host === 'dianorapanel.com' || str_ends_with($host, '.dianorapanel.com'))) {
            return $url;
        }

        return route('portal');
    }

    private function logla(Request $request, ?int $hesapId, string $hesapAdi, string $rol): void
    {
        try {
            DB::table('panel_loglar')->insert([
                'hesap_id'   => $hesapId,
                'hesap_adi'  => $hesapAdi,
                'rol'        => $rol,
                'yontem'     => $request->method(),
                'yol'        => 'main/' . $request->path(),
                'aksiyon'    => 'giris',
                'ip'         => $request->ip(),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // log tablosu yoksa girişi engelleme
        }
    }
}
