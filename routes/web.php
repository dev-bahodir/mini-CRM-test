<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\WebAuth;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// Public pages --------------------------------------------------------------

Route::get('/widget', function () {
    return view('widget');
});

// Auth pages ---------------------------------------------------------------

Route::get('/login', function () {
    return view('admin.login');
})->name('login');

Route::post('/login', function () {
    $user = \App\Models\User::where('email', request('email'))->first();

    if (!$user) {
        return back()->with('error', 'User topilmadi');
    }

    // cookie yaratish
    return redirect('/admin/tickets')
        ->withCookie(cookie('user_id', $user->id, 60 * 24)); // 1 kun
});

// Protected Admin Panel -----------------------------------------------------

Route::middleware(['web.auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/tickets', function () {
            return view('admin.tickets');
        });

    });
