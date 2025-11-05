<?php

use App\Http\Controllers\MessengerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    // لو المستخدم داخل بالفعل → يروح للمسنجر
    if (Auth::check()) {
        return redirect()->route('messenger');
    }

    // لو مش داخل → يروح للصفحة login
    return redirect()->route('login');
});

Route::get('/messenger/{id?}', [MessengerController::class, 'index'])
    ->middleware('auth')
    ->name('messenger');


// Route::get('/{id?}',[MessengerController::class, 'index'] )
//     ->middleware('auth')
//     ->name('messenger');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth',
    //  'verified'
     ])->name('dashboard');

     
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
