<?php

use Illuminate\Support\Facades\Route;
use Spatie\IcalendarGenerator\Components\Calendar;
use App\Http\Controllers\CalendarController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [CalendarController::class, 'dashboard'])->name('dashboard');