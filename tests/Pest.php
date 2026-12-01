<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

// Unit testleri veritabanına dokunmaz, yalnızca uygulama konteynerine ihtiyaç duyar
pest()->extend(TestCase::class)->in('Unit');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function something()
{
    // ..
}

/*
|--------------------------------------------------------------------------
| T.C. Kimlik Numarası yardımcıları
|--------------------------------------------------------------------------
|
| Depo herkese açık olduğu için testlerde gerçek kurala göre geçerli hiçbir
| numara sabit olarak yazılmaz. Gerçek kuralı ölçmek gereken testler numarayı
| her çalıştırmada rastgele üretir; numara yalnızca bellekteki geçici test
| veritabanında kullanılıp atılır.
|
*/

/**
 * Rastgele ilk 9 hane (ilk hane sıfır olamaz).
 */
function randomFirstNine(): array
{
    $digits = [random_int(1, 9)];

    for ($i = 0; $i < 8; $i++) {
        $digits[] = random_int(0, 9);
    }

    return $digits;
}

/**
 * Geçerli bir T.C. Kimlik Numarası üretir (test verisi için).
 */
function makeIdentityNumber(array $firstNine): string
{
    $d = $firstNine;

    $odd = $d[0] + $d[2] + $d[4] + $d[6] + $d[8];
    $even = $d[1] + $d[3] + $d[5] + $d[7];

    $d[9] = (((($odd * 7) - $even) % 10) + 10) % 10;
    $d[10] = array_sum(array_slice($d, 0, 10)) % 10;

    return implode('', $d);
}

/**
 * Geçerli bir numaranın son hanesini bir artırarak demo modu için test
 * numarası üretir. Sonuç her zaman tek rakamla biter, gerçek olamaz.
 */
function makeTestIdentityNumber(array $firstNine): string
{
    $real = makeIdentityNumber($firstNine);

    return substr($real, 0, 10).((int) $real[10] + 1);
}

/**
 * Gerçek kurala göre geçerli, rastgele bir numara (yalnızca test sırasında üretilir).
 */
function randomRealIdentityNumber(): string
{
    return makeIdentityNumber(randomFirstNine());
}
