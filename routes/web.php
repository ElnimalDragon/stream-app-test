<?php

use App\Http\Controllers\WebhookMessageController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::view('webhooks', 'modules.webhooks.index')->name('webhook');
    Route::get('webhooks/message/{webhook}', [WebhookMessageController::class, 'show'])
        ->name('webhook.message')
        ->missing(fn () => redirect()->route('webhook')->with('error', 'Webhook no encontrado.'));
    Route::post('webhooks/message/{webhook}', [WebhookMessageController::class, 'send'])
        ->name('webhook.message.send')
        ->missing(fn () => redirect()->route('webhook')->with('error', 'Webhook no encontrado.'));
});

require __DIR__.'/settings.php';
