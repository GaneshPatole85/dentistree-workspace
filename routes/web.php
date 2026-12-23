<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PrivacyPolicyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/appointments/store', [AppointmentController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('appointments.store');

// Static Pages
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/services', [ServicesController::class, 'index'])->name('services');
Route::get('/appointment', [HomeController::class, 'appointment'])->name('appointment');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs');
Route::get('/ourteam', [TeamController::class, 'index'])->name('ourteam');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/privacy-policy', [PrivacyPolicyController::class, 'index'])->name('privacy-policy');

// Appointment Actions (signed GET confirmation screen -> POST single-use action)
Route::get('/appointments/{appointment}/confirm', [AppointmentController::class, 'showConfirm'])
    ->middleware('signed')
    ->name('appointments.confirm');
Route::post('/appointments/{appointment}/confirm', [AppointmentController::class, 'confirm'])
    ->middleware('throttle:20,1')
    ->name('appointments.confirm.execute');

Route::get('/appointments/{appointment}/cancel', [AppointmentController::class, 'showCancel'])
    ->middleware('signed')
    ->name('appointments.cancel');
Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])
    ->middleware('throttle:20,1')
    ->name('appointments.cancel.execute');

Route::get('/appointments/{appointment}/complete', [AppointmentController::class, 'showComplete'])
    ->middleware('signed')
    ->name('appointments.complete');
Route::post('/appointments/{appointment}/complete', [AppointmentController::class, 'markCompleted'])
    ->middleware('throttle:20,1')
    ->name('appointments.complete.execute');

Route::get('/appointments/{appointment}/complete/undo', [AppointmentController::class, 'showUndoComplete'])
    ->middleware('signed')
    ->name('appointments.complete.undo');
Route::post('/appointments/{appointment}/complete/undo', [AppointmentController::class, 'undoCompleted'])
    ->middleware('throttle:20,1')
    ->name('appointments.complete.undo.execute');
