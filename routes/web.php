<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\email\FormSubmition;
use App\Http\Controllers\OpenAIController;

/* Public Routes */

Route::get('/login', [AuthController::class, 'loginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::get('/verify-otp', function () {
    return view('verify_otp');
});

Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);

/* Protected Routes */

Route::middleware(['auth'])->group(function () {

    // Redirect default route to upload
    Route::get('/', function () {
        return redirect('/upload');
    });

    // Upload Routes
    
    

    // User Routes
    Route::get('myuser',[UserController::class,'myuser']);
    Route::get('delete/{id}',[UserController::class,'deletemyuser']);
    Route::get('edit/{id}',[UserController::class,'editmyuser']);
    Route::post('edit/{id}', [UserController::class,'updatemyuser']);
    Route::post('delete-multi',[UserController::class,'deleteMultiple']);
    Route::get('mail',[MailController::class,'sendEmail']);
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
        //form submition pe mail jaye
    Route::get('form',[FormSubmition::class,'formpage']);   
    Route::post('form',[FormSubmition::class,'formsubmit']);  
    Route::get('/chat', [OpenAIController::class, 'index']);
Route::post('/chat', [OpenAIController::class, 'ask']);
    
});