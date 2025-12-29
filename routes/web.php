<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/', [HomeController::class, 'index']);

Route::prefix('admin')->group(function() {
    Route::resource('skills', SkillController::class);
});
Route::delete('/admin/skills/{id}',
[SkillController::class, 'destroy'])->name('skills.destroy');

Route::get('admin/skills/{$id}/edit',
[SkillController::class, 'edit'])->name('skills.update');

Route::put('/admin/skills/{$id}', [SkillController::class, 'update'])->name('skills.update');
