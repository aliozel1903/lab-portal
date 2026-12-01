<?php

use App\Rules\TurkishIdentityNumber;
use Illuminate\Support\Facades\Validator;

function passesIdentityRule(mixed $value, bool $demoMode = false): bool
{
    return Validator::make(
        ['identity_number' => $value],
        ['identity_number' => [new TurkishIdentityNumber($demoMode)]]
    )->passes();
}

it('geçerli bir kimlik numarasını kabul eder', function () {
    expect(passesIdentityRule(makeIdentityNumber(randomFirstNine())))->toBeTrue();
});

it('harf veya kelime içeren girdileri reddeder', function (string $value) {
    expect(passesIdentityRule($value))->toBeFalse();
})->with(['ahmet', 'abc12345678', '1234567890a', 'onbir hane!', '', '   ']);

it('11 haneli olmayan numaraları reddeder', function (string $value) {
    expect(passesIdentityRule($value))->toBeFalse();
})->with(['1', '1234567890', '123456789012']);

it('sıfır ile başlayan numaraları reddeder', function () {
    $valid = makeIdentityNumber(randomFirstNine());

    expect(passesIdentityRule('0'.substr($valid, 1)))->toBeFalse();
});

it('doğrulama algoritmasından geçmeyen numaraları reddeder', function () {
    // Yaygın olarak denenen ama algoritmaya uymayan numaralar
    expect(passesIdentityRule('12345678901'))->toBeFalse()
        ->and(passesIdentityRule('11111111111'))->toBeFalse();
});

it('son hanesi bozulmuş numaraları reddeder', function () {
    $valid = makeIdentityNumber(randomFirstNine());
    $lastDigit = (int) $valid[10];
    $broken = substr($valid, 0, 10).(($lastDigit + 1) % 10);

    expect(passesIdentityRule($valid))->toBeTrue()
        ->and(passesIdentityRule($broken))->toBeFalse();
});

it('geçerli numaralar daima çift rakamla biter', function () {
    // 11. hane kuralının doğal sonucu: tek rakamla biten geçerli TCKN yoktur
    for ($i = 0; $i < 500; $i++) {
        $number = makeIdentityNumber(randomFirstNine());

        expect(passesIdentityRule($number))->toBeTrue()
            ->and((int) $number[10] % 2)->toBe(0);
    }
});

/* ---------------- Demo modu ---------------- */

it('demo modunda gerçek olabilecek numarayı reddeder', function () {
    expect(passesIdentityRule(makeIdentityNumber(randomFirstNine()), demoMode: true))->toBeFalse();
});

it('demo modunda son hanesi bir fazla olan test numarasını kabul eder', function () {
    expect(passesIdentityRule(makeTestIdentityNumber([1, 2, 3, 4, 5, 6, 7, 8, 9]), demoMode: true))->toBeTrue();
});

it('normal modda test numarasını reddeder', function () {
    expect(passesIdentityRule(makeTestIdentityNumber([1, 2, 3, 4, 5, 6, 7, 8, 9])))->toBeFalse();
});

it('demo modunda da temel kuralları uygular', function (string $value) {
    expect(passesIdentityRule($value, demoMode: true))->toBeFalse();
})->with(['ahmet', '123', '01234567891', '12345678901']);

it('demo modunda son hanesi rastgele tek olan numarayı reddeder', function () {
    $real = makeIdentityNumber(randomFirstNine());
    $wrongOdd = substr($real, 0, 10).(((int) $real[10] + 3) % 10);

    expect(passesIdentityRule($wrongOdd, demoMode: true))->toBeFalse();
});

it('demo modunda kabul edilen her numara tek rakamla biter', function () {
    // Gerçek numaralar daima çift bittiği için hiçbiri gerçek bir kişiye ait olamaz
    for ($i = 0; $i < 500; $i++) {
        $number = makeTestIdentityNumber(randomFirstNine());

        expect(passesIdentityRule($number, demoMode: true))->toBeTrue()
            ->and((int) $number[10] % 2)->toBe(1);
    }
});
