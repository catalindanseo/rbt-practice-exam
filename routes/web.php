<?php

//--- --- Controllers -------------------------------------------------------------------------------------------------
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\PracticeController;
use App\Http\Controllers\SitemapController;

//--- --- Support -----------------------------------------------------------------------------------------------------
use Illuminate\Support\Facades\Route;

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

//--- --- Home --------------------------------------------------------------------------------------------------------
Route::get('/', [ApplicationController::class, 'home'])->name('home');
Route::get('/about', [ApplicationController::class, 'about'])->name('about');
Route::get('/privacy-policy', [ApplicationController::class, 'privacy'])->name('privacy');

//--- --- Exam --------------------------------------------------------------------------------------------------------
Route::get('/quizzes/{slug}', [ExamController::class, 'show'])->name('exam.show');

//--- --- Practice ----------------------------------------------------------------------------------------------------
Route::get('/practice/missed', [PracticeController::class, 'missed'])->name('practice.missed');
Route::get('/practice/{domain}', [PracticeController::class, 'domain'])->name('practice.domain');
Route::get('/flashcards', [PracticeController::class, 'flashcards'])->name('flashcards');

//-- --- Sitemaps ------------------------------------------------------------------------------------------------------
Route::get('/sitemaps', [SitemapController::class, 'index'])->name('sitemaps');
