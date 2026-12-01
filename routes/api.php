<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TestResultController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Herkese açık rotalar. Her ikisi de deneme yanılma saldırılarına açık olduğu
// için IP başına dakikalık istek sınırı uygulanıyor.
Route::post('/sonuc/{barcode}', [TestResultController::class, 'getResultByBarcode'])
    ->middleware('throttle:hasta-sorgu');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:giris');

// Sadece giriş yapmış (token'ı olan) kullanıcıların erişebileceği rotalar
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        $user = $request->user();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]);
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    // Tüm sonuçları listeleme
    Route::get('/sonuclar', [TestResultController::class, 'getAllResults']);

    // Dashboard istatistikleri
    Route::get('/istatistikler', [TestResultController::class, 'getStatistics']);

    // İçerik değiştiren dört rota (ekleme, düzenleme, geri yükleme, silme)
    // salt okunur demoda 'demo.readonly' ile reddedilir.

    // Yeni kayıt ekleme
    Route::post('/sonuclar', [TestResultController::class, 'store'])
        ->middleware('demo.readonly');

    Route::put('/sonuclar/{id}', [TestResultController::class, 'update'])->whereNumber('id')
        ->middleware('demo.readonly');

    // Hastanın tam adını açan uç noktalar yalnızca laboratuvar personeline
    // açıktır; ad açma ve yazdırma ayrıca sistem loguna yazılır
    Route::middleware('staff')->group(function () {
        Route::get('/sonuclar/{id}', [TestResultController::class, 'show'])->whereNumber('id');
        Route::post('/sonuclar/{id}/ad-goster', [TestResultController::class, 'revealName'])
            ->whereNumber('id')
            ->middleware('throttle:ad-goster');
        Route::get('/sonuclar/{id}/belge', [TestResultController::class, 'printDocument'])
            ->whereNumber('id');
    });

    // Silme, çöp kutusu ve sistem logları yalnızca yönetici rolündeki kullanıcılara açık
    Route::middleware('admin')->group(function () {
        // Çöp kutusu rotaları parametreli rotalardan önce tanımlanmalı
        Route::get('/sonuclar/cop-kutusu', [TestResultController::class, 'getTrashedResults']);
        Route::put('/sonuclar/{id}/geri-yukle', [TestResultController::class, 'restore'])
            ->whereNumber('id')
            ->middleware('demo.readonly');

        Route::delete('/sonuclar/{id}', [TestResultController::class, 'destroy'])->whereNumber('id')
            ->middleware('demo.readonly');
        Route::get('/loglar', [TestResultController::class, 'getLogs']);
        Route::get('/erisim-loglari', [TestResultController::class, 'getAccessLogs']);
    });
});
