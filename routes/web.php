<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return 'hai';
});

Route::get('/home/{param1}/{param2}', function ($param1, $param2) {
    return 'hai ' . $param1 . $param2;
});

Route::get('/nama/{nama}/umur/{umur}', function ($nama, $umur) {
    return 'Nama saya ' . $nama . ' dan umur saya ' . $umur;
});


Route::get('/about', function () {
    return view('halaman-about');
});

Route::get('/home', [HomeController::class, 'index'])
    ->name('home');

Route::post('question/store', [QuestionController::class, 'store'])
    ->name('question.store');

Route::get('/question/respon', function () {
    return view('home-question-respon', session('data', []));
})->name('question.respon');

route::get('admin/dashboard',[DashboardController::class, 'index'])
    ->name('dashboard');

    //Gunakan name jika menggunakan Route

Route::resource('pelanggan', PelangganController::class);
