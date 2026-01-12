<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LiveCallController;
use App\Http\Controllers\MentorSlotController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentBookingController;
use Illuminate\Support\Facades\Route;


Route::get('/live/{room}', function($room){
    return view('live-calls.room', compact('room'));
});
Route::get('/', [CourseController::class, 'home']);
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{course}', [CourseController::class, 'show']);
Route::post('/calls/{call}/end', [LiveCallController::class, 'end']);
Route::middleware(['auth'])->prefix('mentor')->group(function(){
    Route::get('/slots', [MentorSlotController::class,'index']);
    Route::post('/slots', [MentorSlotController::class,'store']);
});
Route::middleware('auth')->group(function () {
    // Cart & Payments
    Route::post('/cart/add/{course}', [PaymentController::class, 'addToCart']);
    Route::get('/cart', [PaymentController::class, 'cart']);
    Route::post('/checkout', [PaymentController::class, 'checkout']);

    // Enrollments
    Route::get('/my-courses', [EnrollmentController::class, 'index']);

    // Live Calls
    Route::get('/live/room/{call}', [LiveCallController::class,'room'])->name('live.room');
    Route::get('/live-calls', [LiveCallController::class, 'index'])->name("live-calls");
    Route::post('/live/free/{mentor}', [LiveCallController::class,'startFreeCall'])->name('live.free');
    Route::post('/live/join/{lesson}', [LiveCallController::class, 'joinLesson']);    
});
Route::middleware(['auth'])->group(function () {
    Route::get('/mentor/slots', [MentorSlotController::class, 'index']);
    Route::post('/mentor/slots', [MentorSlotController::class, 'store']);
    Route::delete('/mentor/slots/{slot}', [MentorSlotController::class, 'destroy']);
});

// student booking
Route::get('/mentors/{mentor}/book', [StudentBookingController::class, 'show']);
Route::post('/slots/{slot}/book', [StudentBookingController::class, 'book']);
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
