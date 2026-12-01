<?php

/*
 * Salt okunur demo (DEMO_READONLY)
 *  - Açıkken kayıt ekleme, düzenleme, geri yükleme ve silme sunucuda reddedilir
 *  - Kapalıyken bu işlemler eskisi gibi çalışır
 *  - Sorgulama, giriş, listeleme, ad gösterme, loglar ve yazdırma her durumda çalışır
 */

use App\Models\Patient;
use App\Models\SystemLog;
use App\Models\TestResult;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

const READONLY_MESSAGE = 'Bu demo salt okunurdur; kayıt eklenemez, değiştirilemez ve silinemez.';

function readonlyUser(string $role): User
{
    return User::create([
        'name' => 'Salt '.$role,
        'email' => $role.'@salt-okunur.test',
        'role' => $role,
        'password' => Hash::make('sifre-1234'),
    ]);
}

function readonlyResult(string $barcode = 'LP-SALT0001', string $identity = '10000000147'): TestResult
{
    $patient = Patient::create(['identity_number' => $identity, 'full_name' => 'Ayşe Yılmaz']);

    return TestResult::create([
        'patient_id' => $patient->id,
        'barcode_number' => $barcode,
        'test_name' => 'Hemogram',
        'result_details' => 'Normal',
    ]);
}

/**
 * Veritabanındaki içeriğin tam bir görüntüsü: hasta ve tahlil kayıtları
 * (silinmişler dahil, tüm alanlarıyla) ve sistem logu sayısı.
 */
function contentSnapshot(): array
{
    return [
        'patients' => Patient::orderBy('id')->get()->map->getAttributes()->all(),
        'results' => TestResult::withTrashed()->orderBy('id')->get()->map->getAttributes()->all(),
        'system_logs' => SystemLog::count(),
    ];
}

function newRecordPayload(): array
{
    return [
        'identity_number' => '10000000215',
        'full_name' => 'Mehmet Demir',
        'test_name' => 'Vitamin D',
        'result_details' => 'Normal',
    ];
}

beforeEach(function () {
    config(['app.demo_mode' => true]);
});

/* ---------------- Salt okunur açıkken ---------------- */

it('salt okunur demoda yeni kayıt eklenemez', function (string $role) {
    config(['app.demo_readonly' => true]);
    Sanctum::actingAs(readonlyUser($role));
    readonlyResult();
    $before = contentSnapshot();

    $this->postJson('/api/sonuclar', newRecordPayload())
        ->assertStatus(403)
        ->assertExactJson(['message' => READONLY_MESSAGE]);

    expect(contentSnapshot())->toEqual($before);
})->with(['admin', 'laborant']);

it('salt okunur demoda istek denetleyiciye ulaşmaz, boş istek bile doğrulamaya girmeden reddedilir', function () {
    config(['app.demo_readonly' => true]);
    Sanctum::actingAs(readonlyUser('admin'));

    $this->postJson('/api/sonuclar', [])
        ->assertStatus(403)
        ->assertJsonMissingPath('errors');
});

it('salt okunur demoda kayıt düzenlenemez', function (string $role) {
    config(['app.demo_readonly' => true]);
    Sanctum::actingAs(readonlyUser($role));
    $result = readonlyResult();
    $before = contentSnapshot();

    $this->putJson('/api/sonuclar/'.$result->id, ['test_name' => 'Değiştirildi', 'result_details' => 'Değiştirildi'])
        ->assertStatus(403);

    expect(contentSnapshot())->toEqual($before)
        ->and($result->fresh()->test_name)->toBe('Hemogram');
})->with(['admin', 'laborant']);

it('salt okunur demoda kayıt silinemez', function (string $role) {
    config(['app.demo_readonly' => true]);
    Sanctum::actingAs(readonlyUser($role));
    $result = readonlyResult();
    $before = contentSnapshot();

    $this->deleteJson('/api/sonuclar/'.$result->id)->assertStatus(403);

    expect(contentSnapshot())->toEqual($before)
        ->and($result->fresh()->trashed())->toBeFalse();
})->with(['admin', 'laborant']);

it('salt okunur demoda çöp kutusundan geri yükleme yapılamaz', function (string $role) {
    config(['app.demo_readonly' => true]);
    Sanctum::actingAs(readonlyUser($role));
    $result = readonlyResult();
    $result->delete();
    $before = contentSnapshot();

    $this->putJson('/api/sonuclar/'.$result->id.'/geri-yukle')->assertStatus(403);

    expect(contentSnapshot())->toEqual($before)
        ->and(TestResult::withTrashed()->find($result->id)->trashed())->toBeTrue();
})->with(['admin', 'laborant']);

it('salt okunur demoda yönetici için de yazma reddi aynı mesajla döner', function () {
    config(['app.demo_readonly' => true]);
    Sanctum::actingAs(readonlyUser('admin'));
    $result = readonlyResult();

    $this->deleteJson('/api/sonuclar/'.$result->id)->assertExactJson(['message' => READONLY_MESSAGE]);
    $this->putJson('/api/sonuclar/'.$result->id.'/geri-yukle')->assertExactJson(['message' => READONLY_MESSAGE]);
    $this->putJson('/api/sonuclar/'.$result->id, [])->assertExactJson(['message' => READONLY_MESSAGE]);
});

it('salt okunur demoda okuma ve uygulamanın kendi kayıtları çalışmaya devam eder', function () {
    config(['app.demo_readonly' => true]);
    $result = readonlyResult();
    $trashed = readonlyResult('LP-SALT0002', '10000000215');
    $trashed->delete();
    $admin = readonlyUser('admin');

    // Herkese açık hasta sorgusu
    $this->postJson('/api/sonuc/LP-SALT0001', ['identity_last_four' => '0147'])
        ->assertOk()
        ->assertJsonPath('patient_name', 'A*** Y***');

    // Giriş ve çıkış (Sanctum token'ı yazılır ve silinir)
    $token = $this->postJson('/api/login', ['email' => $admin->email, 'password' => 'sifre-1234'])
        ->assertOk()
        ->json('token');
    $this->withHeader('Authorization', 'Bearer '.$token)->postJson('/api/logout')->assertOk();
    $this->app['auth']->forgetGuards();

    Sanctum::actingAs($admin);

    $this->getJson('/api/sonuclar')->assertOk()->assertJsonPath('total', 1);
    $this->getJson('/api/istatistikler')->assertOk()->assertJsonPath('trashed_tests', 1);
    $this->getJson('/api/sonuclar/'.$result->id)->assertOk();
    $this->getJson('/api/sonuclar/cop-kutusu')->assertOk()->assertJsonCount(1);

    // Ad gösterme ve yazdırma çalışır ve sistem loguna yazılır
    $this->postJson('/api/sonuclar/'.$result->id.'/ad-goster')
        ->assertOk()
        ->assertExactJson(['full_name' => 'Ayşe Yılmaz']);
    $this->getJson('/api/sonuclar/'.$result->id.'/belge')->assertOk();

    expect(SystemLog::pluck('action')->all())->toBe(['Görüntüleme', 'Yazdırma']);

    $this->getJson('/api/loglar')->assertOk()->assertJsonCount(2);
    $this->getJson('/api/erisim-loglari')->assertOk();
});

/* ---------------- Salt okunur kapalıyken ---------------- */

it('salt okunur kapalıyken kayıt ekleme, düzenleme, silme ve geri yükleme eskisi gibi çalışır', function () {
    config(['app.demo_readonly' => false]);
    Sanctum::actingAs(readonlyUser('admin'));

    $this->postJson('/api/sonuclar', newRecordPayload())->assertStatus(201);
    $result = TestResult::sole();

    $this->putJson('/api/sonuclar/'.$result->id, ['test_name' => 'Güncel', 'result_details' => 'Güncel'])->assertOk();
    $this->deleteJson('/api/sonuclar/'.$result->id)->assertOk();
    expect($result->fresh()->trashed())->toBeTrue();

    $this->putJson('/api/sonuclar/'.$result->id.'/geri-yukle')->assertOk();

    expect($result->fresh()->trashed())->toBeFalse()
        ->and($result->fresh()->test_name)->toBe('Güncel');
});

it('salt okunur kapalıyken laborant kayıt ekleyip düzenleyebilir ama silemez', function () {
    config(['app.demo_readonly' => false]);
    Sanctum::actingAs(readonlyUser('laborant'));

    $this->postJson('/api/sonuclar', newRecordPayload())->assertStatus(201);
    $result = TestResult::sole();

    $this->putJson('/api/sonuclar/'.$result->id, ['test_name' => 'Güncel', 'result_details' => 'Güncel'])->assertOk();
    $this->deleteJson('/api/sonuclar/'.$result->id)
        ->assertStatus(403)
        ->assertJsonPath('message', 'Bu işlem için yönetici yetkisi gerekiyor.');
});

/* ---------------- Arayüz ---------------- */

it('salt okunur demoda arayüz bilgilendirir ve yazma düğmelerini devre dışı gösterir', function () {
    config(['app.demo_readonly' => true]);

    $this->get('/')->assertOk()
        ->assertSee('Bu bir demo sistemidir.')
        ->assertSee('Demo salt okunurdur.')
        ->assertSee('id="addNewBtn" disabled', false)
        ->assertSee('var DEMO_READONLY = true;', false);
});

it('salt okunur kapalıyken arayüzde salt okunur notu ve devre dışı düğme yoktur', function () {
    config(['app.demo_readonly' => false]);

    $this->get('/')->assertOk()
        ->assertSee('Bu bir demo sistemidir.')
        ->assertDontSee('Demo salt okunurdur.')
        ->assertDontSee('id="addNewBtn" disabled', false)
        ->assertSee('var DEMO_READONLY = false;', false);
});
