<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HolidayController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('holidays',[HolidayController::class, 'index'])->name('holidays.index');
Route::middleware('throttle:30,1')->get('/get-holidays', [HolidayController::class, 'fetch']);

Route::get('calendarific-holidays',[HolidayController::class, 'calendarific_index'])->name('calendarific.index');
Route::middleware('throttle:30,1')->get('/get-calendarific-holidays', [HolidayController::class, 'calendarific_fetch']);

Route::get('google-holidays',[HolidayController::class, 'google_index'])->name('google.index');
Route::middleware('throttle:30,1')->get('/get-google-holidays', [HolidayController::class, 'google_fetch']);


