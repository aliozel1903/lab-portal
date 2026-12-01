<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Salt okunur demoda içerik değiştiren istekleri reddeder.
 *
 * Herkese açık demoda kimsenin (personel ya da yönetici olarak giriş yapsa
 * bile) gerçek hasta adı veya tahlil sonucu yazamaması için kayıt ekleme,
 * düzenleme, silme ve geri yükleme rotalarına bağlanır. İstek denetleyiciye
 * hiç ulaşmaz. Uygulamanın kendi iç kayıtları (giriş token'ı, işlem ve
 * erişim logları) bu ara katmandan etkilenmez.
 */
class BlockWritesInReadonlyDemo
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.demo_readonly')) {
            return response()->json([
                'message' => 'Bu demo salt okunurdur; kayıt eklenemez, değiştirilemez ve silinemez.',
            ], 403);
        }

        return $next($request);
    }
}
