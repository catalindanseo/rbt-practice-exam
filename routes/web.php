<?php

//--- --- Controllers -------------------------------------------------------------------------------------------------
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\GuideController;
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

//--- --- Guides ------------------------------------------------------------------------------------------------------
Route::get('/rbt-exam', [GuideController::class, 'exam'])->name('exam-guide');
Route::get('/how-to-become-an-rbt', [GuideController::class, 'career'])->name('career');
Route::get('/study-guide', [GuideController::class, 'index'])->name('study-guide');
Route::get('/study-guide/{domain}', [GuideController::class, 'area'])->name('study-guide.area');

//--- --- Exam --------------------------------------------------------------------------------------------------------
Route::get('/quizzes/{slug}', [ExamController::class, 'show'])->name('exam.show');

//--- --- Practice ----------------------------------------------------------------------------------------------------
Route::get('/practice/missed', [PracticeController::class, 'missed'])->name('practice.missed');
Route::get('/practice/{domain}', [PracticeController::class, 'domain'])->name('practice.domain');
Route::get('/flashcards', [PracticeController::class, 'flashcards'])->name('flashcards');

//--- --- Search engines ----------------------------------------------------------------------------------------------
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::permanentRedirect('/sitemaps', '/sitemap.xml');
