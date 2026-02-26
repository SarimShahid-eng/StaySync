<?php

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\IcalSourceController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Auth::routes(['register' => false, 'reset' => false]);
// Route::get('/', fn () => redirect()->route('calendar.index'));

// Calendar views
Route::middleware('auth')->group(function () {

    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/list', [CalendarController::class, 'list'])->name('calendar.list');

    // iCal source management
    Route::resource('sources', IcalSourceController::class)->except(['show']);

    // Sync actions
    Route::post('/sources/{source}/sync', [IcalSourceController::class, 'sync'])->name('sources.sync');
    Route::post('/sources/sync-all', [IcalSourceController::class, 'syncAll'])->name('sources.sync-all');
});
Route::controller(LoginController::class)->group(function () {
    Route::get('login', 'login')->name('login');
    Route::post('login', 'authenticate')->name('login');
    Route::post('logout','logout')->name('logout')->middleware('auth');
});
