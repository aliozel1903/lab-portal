<?php

/*
 * İletişim bilgisi: sayfada bir "İletişim" bağlantısı bulunur, ama e-posta
 * adresi kaynakta açık yazılmaz (spam toplayan botlar bulamasın diye).
 */

it('ana sayfada iletişim bağlantısı vardır', function () {
    $this->get('/')->assertOk()
        ->assertSee('id="contactLink"', false)
        ->assertSee('İletişim');
});

it('e-posta adresi sayfa kaynağında açık yazılmaz', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)->not->toContain('hello@aliozel.dev')
        ->and($html)->not->toContain('mailto:')
        ->and(preg_match('/[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+\.[A-Za-z]{2,}/', $html))->toBe(0);
});

it('bağlantıdaki ters çevrilmiş değer doğru adrese karşılık gelir', function () {
    $html = $this->get('/')->getContent();

    preg_match('/id="contactLink"[^>]*data-r="([^"]+)"/', $html, $m);

    expect(strrev(html_entity_decode($m[1] ?? '')))->toBe('hello@aliozel.dev');
});
