<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SpaceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SpaceController as AdminSpaceController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', function () { return view('about'); })->name('about');

Route::get('/contact', function () { return view('contact'); })->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

Route::prefix('spaces')->name('spaces.')->group(function () 
{
    Route::get('/', [SpaceController::class, 'index'])->name('index');
    Route::get('/search', [SpaceController::class, 'search'])->name('search');    
    Route::get('/{space}', [SpaceController::class, 'show'])->name('show');
});

Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

Route::middleware(['auth', 'verified'])->group(function () 
{
    Route::get('/spaces/{space}/book', [SpaceController::class, 'book'])->name('spaces.book');
    Route::post('/spaces/{space}/booking', [SpaceController::class, 'storeBooking'])->name('space.booking.store');
    
    Route::prefix('payment')->name('payment.')->group(function () 
    {
        Route::get('/{booking}', [PaymentController::class, 'show'])->name('show');
        Route::post('/{booking}/pay', [PaymentController::class, 'pay'])->name('pay');
        Route::get('/{booking}/success', [PaymentController::class, 'success'])->name('success');
        Route::get('/{booking}/cancel', [PaymentController::class, 'cancel'])->name('cancel');
    });

    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    Route::prefix('bookings')->name('bookings.')->group(function () 
    {
        Route::delete('/{booking}', [UserBookingController::class, 'cancel'])->name('cancel');
    });

    Route::prefix('profile')->name('profile.')->group(function () 
    {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () 
{
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('spaces', AdminSpaceController::class);
    
    Route::prefix('bookings')->name('bookings.')->group(function () 
    {
        Route::get('/', [BookingController::class, 'index'])->name('index');
        Route::get('/{booking}', [BookingController::class, 'show'])->name('show');
        Route::put('/{booking}', [BookingController::class, 'update'])->name('update');
        Route::put('/{booking}/confirm', [BookingController::class, 'confirm'])->name('confirm');
        Route::put('/{booking}/cancel', [BookingController::class, 'cancel'])->name('cancel');
    });
    
    Route::prefix('users')->name('users.')->group(function () 
    {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
    });

    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');
});


Route::get('/convert-to-jalali', function(Request $request) {
    $date = $request->date;
    $jalali = jdate($date);
    return response()->json([
        'jalali' => $jalali->format('Y/m/d')
    ]);
});

Route::get('/spaces/{space}/availability', [SpaceController::class, 'getAvailability'])->name('spaces.availability');


require __DIR__ . '/auth.php';