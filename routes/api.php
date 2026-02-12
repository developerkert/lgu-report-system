<?php

use App\Http\Controllers\SmsWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/sms/inbound', [SmsWebhookController::class, 'inbound']);
