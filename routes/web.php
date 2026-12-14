<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Dashboard\DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/generate-key', [App\Http\Controllers\Dashboard\DashboardController::class, 'generateApiKey'])->name('dashboard.generate-key');

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/profile', [App\Http\Controllers\Dashboard\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [App\Http\Controllers\Dashboard\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/account', [App\Http\Controllers\Dashboard\ProfileController::class, 'updateAccount'])->name('profile.account.update');
        
        Route::get('/about', [App\Http\Controllers\Dashboard\AboutController::class, 'edit'])->name('about.edit');
        Route::put('/about', [App\Http\Controllers\Dashboard\AboutController::class, 'update'])->name('about.update');
        
        Route::resource('projects', App\Http\Controllers\Dashboard\ProjectController::class);
        Route::resource('skills', App\Http\Controllers\Dashboard\SkillController::class);
        Route::resource('experiences', App\Http\Controllers\Dashboard\ExperienceController::class);
        Route::resource('posts', App\Http\Controllers\Dashboard\PostController::class);
        Route::patch('/posts/{post}/autosave', [App\Http\Controllers\Dashboard\PostController::class, 'autosave'])->name('posts.autosave');
        Route::post('/posts/media', [App\Http\Controllers\Dashboard\PostMediaController::class, 'store'])->name('posts.media.store');
        Route::delete('/posts/media/{media}', [App\Http\Controllers\Dashboard\PostMediaController::class, 'destroy'])->name('posts.media.destroy');
        Route::resource('certificates', App\Http\Controllers\Dashboard\CertificateController::class);
        Route::resource('wall-apps', App\Http\Controllers\Dashboard\WallAppController::class);
        Route::resource('contacts', App\Http\Controllers\Dashboard\ContactMessageController::class)->only(['index', 'destroy']);
        Route::get('/blogs', fn () => redirect()->route('dashboard.posts.index', request()->query(), 301));
    });
});

require __DIR__.'/auth.php';
