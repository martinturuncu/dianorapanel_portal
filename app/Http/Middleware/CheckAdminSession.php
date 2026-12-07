<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * siparis'teki CheckAdminSession ile aynı mantık. Oturum bütün
 * *.dianorapanel.com uygulamalarında ortak (aynı sessions tablosu + çerez).
 */
class CheckAdminSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('is_admin') !== true) {
            return redirect()->guest(route('login'));
        }

        $hesapId = $request->session()->get('hesap_id');
        if ($hesapId) {
            try {
                $hesap = DB::table('panel_hesaplar')->where('id', $hesapId)->first();
                $girisZamani = $request->session()->get('giris_zamani', 0);
                $sonlandirildiMi = $hesap && $hesap->oturum_gecersiz_at
                    && \Illuminate\Support\Carbon::parse($hesap->oturum_gecersiz_at)->timestamp > $girisZamani;

                if (!$hesap || !$hesap->aktif || $sonlandirildiMi) {
                    $request->session()->invalidate();
                    return redirect()->route('login')->withErrors(['password' => 'Oturumunuz sonlandırıldı, tekrar giriş yapın.']);
                }
            } catch (\Throwable $e) {
                // panel_hesaplar yoksa sessizce geç
            }
        }

        // Kısıtlı (yalnızca Zirkon) oturum portalı göremez, siparis'teki Zirkon sayfasına gider
        if ($request->session()->get('access_level') === 'zirkon') {
            return redirect()->away(rtrim(config('panel.siparis_url'), '/') . '/zirkon-hesap');
        }

        return $next($request);
    }
}
