<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\AuthenticatedSessionController;


Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
// Route::get('/etudiant', function () {
//     return view('etudiant.index');
// })->middleware(['auth'])->name('etudiant.index');
Route::get('/dash',[DashboardAdminController::class,'index'])
->middleware(['auth','admin'])->name('dashAdmin');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('etudiant',EtudiantController::class);
});

require __DIR__.'/auth.php';
