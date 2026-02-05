<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// require __DIR__.'/auth.php';

/* 
    -- Front Route --
*/

Route::prefix('/')->name('front.')->group(function () {

    Route::view('', 'front.index')->name('index');
    Route::view('about', 'front.about')->name('about');
    Route::view('service', 'front.service')->name('service');
    Route::view('contact', 'front.contact')->name('contact');
    Route::view('project', 'front.project')->name('project');
    Route::view('team', 'front.team')->name('team');
    Route::view('testimonial', 'front.testimonial')->name('testimonial');
    Route::view('notfound', 'front.notfound')->name('notfound');
});


/* 
    -- Admin Dashboard Route --
*/
Route::prefix('/admin')->name('admin.')->group(function () {

    Route::middleware('admin')->group(function () {

        Route::view('', 'admin.index')->name('index');
        Route::view('settings', 'admin.settings.index')->name('settings');
        Route::view('skills', 'admin.skills.index')->name('skills');
        Route::view('subscribers', 'admin.subscribers.index')->name('subscribers');
        Route::view('counters', 'admin.counters.index')->name('counters');
        Route::view('services', 'admin.services.index')->name('services');
        Route::view('messages', 'admin.messages.index')->name('messages');
        Route::view('categories', 'admin.categories.index')->name('categories');
        Route::view('projects', 'admin.projects.index')->name('projects');
    });

    Route::view('/login', 'admin.auth.login')->middleware('guest:admin')->name('login');
});
