<?php

/*
 * Gizlilik sayfası ve kendi sunucumuzdan yüklenen kütüphaneler
 *  - /gizlilik aydınlatma metni veri sorumlusunu ve yurt dışı sağlayıcıları açıklar
 *  - E-posta adresi kaynakta açık yazılmaz
 *  - Sayfalar dışarıdan (CDN) dosya yüklemez; yerel dosyalar bütünlük özetleriyle eşleşir
 */

it('gizlilik sayfası veri sorumlusunu, işlenen verileri ve sağlayıcıları açıklar', function () {
    $this->get('/gizlilik')->assertOk()
        ->assertSee('Veri sorumlusu')
        ->assertSee('Ali Özel')
        ->assertSee('IP adresiniz ve tarayıcı bilginiz kaydedilmez.')
        ->assertSee('Vercel')
        ->assertSee('Neon')
        ->assertSee('KVKK 11. madde');
});

it('gizlilik sayfasında e-posta adresi kaynakta açık yazılmaz', function () {
    $html = $this->get('/gizlilik')->getContent();

    preg_match('/id="revealEmail"[^>]*data-r="([^"]+)"/', $html, $m);

    expect($html)->not->toContain('hello@aliozel.dev')
        ->and($html)->not->toContain('mailto:')
        ->and(strrev(html_entity_decode($m[1] ?? '')))->toBe('hello@aliozel.dev');
});

it('ana sayfanın alt bilgisinde gizlilik bağlantısı vardır', function () {
    $this->get('/')->assertOk()->assertSee('href="/gizlilik"', false);
});

it('sayfalar dışarıdan dosya yüklemez', function (string $url) {
    $html = $this->get($url)->assertOk()->getContent();

    preg_match_all('/<(?:script|link)\b[^>]*(?:src|href)="([^"]+)"/i', $html, $m);

    expect($m[1])->not->toBeEmpty();

    foreach ($m[1] as $src) {
        expect($src)->toStartWith('/assets/');
    }
})->with(['/', '/yazdir/1', '/gizlilik']);

it('yerel kütüphane dosyaları sayfadaki bütünlük özetleriyle eşleşir', function () {
    $html = $this->get('/')->getContent().$this->get('/gizlilik')->getContent();

    preg_match_all('/(?:src|href)="(\/assets\/[^"]+)"\s+(?:rel="stylesheet"\s+)?integrity="(sha\d+)-([^"]+)"/', $html, $m, PREG_SET_ORDER);

    expect($m)->not->toBeEmpty();

    foreach ($m as [, $path, $algo, $hash]) {
        $file = public_path(ltrim($path, '/'));

        expect(is_file($file))->toBeTrue()
            ->and(base64_encode(hash($algo, file_get_contents($file), true)))->toBe($hash);
    }
});

it('vercel yönlendirmesi kütüphane dosyalarını uygulamadan önce sunar', function () {
    $routes = json_decode(file_get_contents(base_path('vercel.json')), true)['routes'];

    expect($routes[0]['src'])->toBe('/assets/(.*)')
        ->and($routes[0]['dest'])->toBe('/public/assets/$1')
        ->and(end($routes)['dest'])->toBe('/api/index.php');
});
