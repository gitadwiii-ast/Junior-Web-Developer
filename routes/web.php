<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\CatatanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function(){
    Route::resource('/admin/catatan', App\Http\Controllers\Admin\CatatanController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('kategori',KategoriController::class);
    Route::resource('catatan',CatatanController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// routes/web.php

Route::prefix('admin')->middleware(['auth'])->group(function () {

    Route::get('/change-password', 
        [App\Http\Controllers\Admin\ChangePasswordController::class, 'index']
    )->name('admin.password.change');

    Route::post('/change-password', 
        [App\Http\Controllers\Admin\ChangePasswordController::class, 'update']
    )->name('admin.password.update');

});





require __DIR__.'/auth.php';
