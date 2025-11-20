<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', [MovieController::class, 'home'])->name('home');
// Semua data film home
Route::get('/home/movies', [MovieController::class, 'homeAllMovies'])->name('home.movies');

//name : memberi identitas route untuk di panggil
Route::get('/schedules/{movie_id}', [MovieController::class, 'movieSchedules'])->name('schedules.detail');

// halaman pilihan kursi
Route::get('/schedules/{scheduleId}/hours/{hourId}/show-seats', [TicketController::class, 'showSeats'])->name('schedules.seats');

Route::middleware('isUser')->group(function(){
    Route::get('/schedules/{scheduleId}/hours/{hourId}/show-seats', [TicketController::class, 'showSeats'])->name('schedules.seats');
    Route::prefix('/tickets')->name('tickets.')->group(function() {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::get('/{ticketId}/order', [TicketController::class, 'ticketOrder'])->name('order');
        // pembuatan barcode pembayaran
        Route::post('/payment', [TicketController::class, 'ticketPayment'])->name('payment');
        // halaman yang menampilkan barcode
        Route::get('/{ticketId}/payment', [TicketController::class, 'ticketPaymentPage'])->name('payment.page');
        Route::patch('/{ticketId}/payment/proof', [TicketController::class, 'paymentProof'])->name('payment.proof');
        Route::get('{ticketId}/receipt', [TicketController::class, 'ticketReceipt'])->name('receipt');
        Route::get('/{ticketId}/pdf', [TicketController::class, 'exportPdf'])->name('export_pdf');
    });
});

//path : kebab, name : snack

//menu "bioskop" pada navbar user (pengguna umum)
Route::get('/cinemas/list', [CinemaController::class, 'cinemaList'])->name('cinemas.list');
Route::get('/cinemas/{cinema_id}/schedules', [CinemaController::class, 'cinemaSchedules'])->name('cinemas.schedules');

Route::middleware('isGuest')->group(function(){
    Route::get('/login', function(){
        return view('login');
    })->name('login');
    Route::post('/login', [UserController::class, 'loginAuth'])->name('login.auth');

    Route::get('/sign-up', function (){
        return view('signup');
    })->name('sign_up');
    Route::post('/sign-up', [UserController::class,'signUp'])->name('sign_up.add');
});

Route::get('/logout', [UserController::class, 'logout'])->name('logout');

// route - controller - model - view : memerlukan data
// route - view : tanpa data

// httpmethod route::
// 1. get -> menamplikan halaman
// 2. post -> menambahkan data
// 3. patch/put -> mengubah data
// 4. deleted -> menghapus data

// prefix(): awalnya, menulis /admin satu kali untuk 16 route CRUD (beberapa route)
// name('admin.') : pake titik karna nnti akan digabungkan (admin.dashboard / admin.cinemas)
// middleware ('isAdmin') : memanggil widdleware yg akan digunakan
// middleware : Authorization, pengaturan hak akss pengguna


// admin
Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function() {
    Route::get('/tickets/chart', [TicketController::class, 'chartData'])->name('tickets.chart');
    Route::get('/dashboard', function() {
        return view('admin.dashboard');
    })->name('dashboard'); //admin dashboard
    // bioskop
    Route::prefix('/cinemas')->name('cinemas.')->group(function() {
        Route::get('/', [CinemaController::class, 'index'])->name('index');
        Route::get('create', function() {
            return view ('admin.cinema.create');
        })->name('create');
        Route::post('/store', [CinemaController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CinemaController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CinemaController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [CinemaController::class, 'destroy'])->name('delete');
        Route::get('/export', [CinemaController::class, 'export'])->name('export');
        Route::get('/datatables', [CinemaController::class, 'datatables'])->name('datatables');
        Route::get('/trash', [CinemaController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [CinemaController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [CinemaController::class, 'deletePermanent'])->name('delete_permanent');
    });
    Route::prefix('users')->name('users.')->group(function() {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/export', [UserController::class, 'export'])->name('export');
        Route::get('/datatables', [UserController::class, 'datatables'])->name('datatables');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
    });

    // data film
    Route::prefix('/movies')->name('movies.')->group(function() {
        Route::get('/chart', [MovieController::class, 'chartData'])->name('chart');
        Route::get('/', [MovieController::class, 'index'])->name('index');
        Route::get('/create', [MovieController::class, 'create'])->name('create');
        Route::post('/store', [MovieController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [MovieController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [MovieController::class, 'update'])->name('update');
        Route::delete('/{id}', [MovieController::class, 'destroy'])->name('delete');
        Route::put('/{id}/toggle', [MovieController::class, 'toggle'])->name('toggle');
        Route::get('/export', [MovieController::class, 'export'])->name('export');
        Route::patch('nonaktif/{id}', [MovieController::class, 'nonaktif'])->name('nonaktif');
        Route::get('/datatables', [MovieController::class, 'datatables'])->name('datatables');
        Route::get('/trash', [MovieController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [MovieController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [MovieController::class, 'deletePermanent'])->name('delete_permanent');
    });
});

Route::middleware('isStaff')->prefix('/staff')->name('staff.')->group(function() {
    Route::get('/dashboard', function() {
        return view('staff.dashboard');
    })->name('dashboard');

    // CRUD promo
    Route::prefix('/promos')->name('promos.')->group(function() {
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('create', function() {
            return view('staff.promo.create');
        })->name('create');
        Route::post('/store', [PromoController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PromoController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PromoController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PromoController::class, 'destroy'])->name('delete');
        Route::put('/{id}/toggle', [PromoController::class, 'toggle'])->name('toggle');
        Route::get('/export', [PromoController::class, 'export'])->name('export');
        Route::patch('nonaktif/{id}', [PromoController::class, 'nonaktif'])->name('nonaktif');
        Route::get('/datatables', [PromoController::class, 'datatables'])->name('datatables');
        Route::get('/trash', [PromoController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PromoController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [PromoController::class, 'deletePermanent'])->name('delete_permanent');
    });

    Route::prefix('/schedules')->name('schedules.')->group(function() {
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('/store', [ScheduleController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        Route::patch('/update/{id}',[ScheduleController::class,'update'])->name('update');
        Route::delete('/delete/{id}', [ScheduleController::class, 'destroy'])->name('delete');
        Route::get('/trash', [ScheduleController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ScheduleController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/datatables', [ScheduleController::class, 'datatables'])->name('datatables');
    });

});
