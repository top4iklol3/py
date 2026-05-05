<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $tickets = \App\Models\Ticket::all();
    return view('welcome', compact('tickets'));
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::middleware('guest')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
});

Route::middleware('auth')->group(function (){
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::group([
        'prefix' => 'admin',
        'middleware' => function ($request, $next) {
            if (auth()->user()->role !== 'admin') {
                abort(403, 'Доступ запрещен');
            }
            return $next($request);
        }
    ], function () {
        Route::get('/dashboard', [TicketController::class, 'index1'])->name('admin.dashboard');
        Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
        Route::get('/tickets/create', [TicketController::class, 'create'])->name('admin.tickets.create');
        Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
        Route::get('/tickets/{ticket}/edit', [TicketController::class, 'edit'])->name('admin.tickets.edit');
        Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
    });

    Route::get('/home', [TicketController::class, 'index'])->name('home');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::post('/tickets/{ticket}/book', [TicketController::class, 'book'])->name('tickets.book');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');

    Route::get('/profile', function () {
        $user = auth()->user()->load('orders.ticket');
        return view('auth.profile', compact('user'));
    })->name('profile');



});
