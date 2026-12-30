<?php

use App\Http\Controllers\WorkController;
use App\Http\Middleware\SecurityHeaders;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware(SecurityHeaders::class)->group(function () {
    Route::get('/', fn () => view('home', ['works' => Work::latest()->get()]));
    Route::view('/login', 'admin.login')->name('login')->middleware('guest');

    Route::post('/login', function (Request $request) {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($data)) {
            return back()->withErrors(['email' => 'البيانات غير صحيحة']);
        }
        $request->session()->regenerate();

        return redirect('/admin');
    })->middleware('throttle:5,1');

    Route::middleware('auth')->group(function () {
        Route::get('/admin', [WorkController::class, 'index']);
        Route::post('/admin/works/{work?}', [WorkController::class, 'save']);
        Route::delete('/admin/works/{work}', [WorkController::class, 'destroy']);
        Route::post('/logout', function (Request $request) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/');
        });
    });
});
