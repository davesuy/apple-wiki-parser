<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeviceController;

Route::get('/', [DeviceController::class, 'index'])->name('devices.index');
Route::get('/api/devices', [DeviceController::class, 'api'])->name('devices.api');
