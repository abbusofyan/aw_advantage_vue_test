<?php

use App\Actions\ShowWeatherPage;
use App\Actions\GetWeatherData;
use App\Actions\EditProfile;
use App\Actions\UpdateProfile;
use App\Actions\DeleteProfile;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/weather', ShowWeatherPage::class)->middleware(['auth', 'verified'])->name('weather');
Route::post('/weather/get', GetWeatherData::class)->middleware(['auth', 'verified'])->name('weather.get');

Route::middleware('auth')->group(function () {
    Route::get('/profile', EditProfile::class)->name('profile.edit');
    Route::patch('/profile', UpdateProfile::class)->name('profile.update');
    Route::delete('/profile', DeleteProfile::class)->name('profile.destroy');
});

require __DIR__.'/auth.php';
