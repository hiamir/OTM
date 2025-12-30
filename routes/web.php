<?php

use App\Filament\User\Pages\Register;
use App\Http\Controllers\Pages\AboutOmjController;
use App\Http\Controllers\Pages\BoardMembersController;
use App\Http\Controllers\Pages\FaqOmjController;
use App\Http\Controllers\Pages\GuidelinesForAuthorController;
use App\Http\Controllers\Pages\GuidelinesForReviewerController;
use App\Http\Controllers\Pages\PolicyController;
use Filament\Facades\Filament;
use Filament\Http\Controllers\Auth\EmailVerificationController;
use Filament\Http\Controllers\Auth\LogoutController;
use Filament\Http\Controllers\RedirectToHomeController;
use Filament\Http\Controllers\RedirectToTenantController;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Route::get('/', function () {
//    return view('start');
//});



Route::get('/', [\App\Http\Controllers\StartController::class, 'index'])->name('home');
Route::get('/guidelines-for-author', [GuidelinesForAuthorController::class, 'index'])->name('guidelines-for-author');
Route::get('/guidelines-for-reviewer', [GuidelinesForReviewerController::class, 'index'])->name('guidelines-for-reviewer');
Route::get('/about-omj', [AboutOmjController::class, 'index'])->name('about-oman-medical-journal');
Route::get('/faq', [FaqOmjController::class, 'index'])->name('frequently-asked-questions');
Route::get('/policy', [PolicyController::class, 'index'])->name('policy');
Route::get('/editorial-board', [BoardMembersController::class, 'index'])->name('editorial-board');


Route::get('invitation_register', Register::class)
    ->prefix('user')
    ->name('filament.user.invitation_register')
    ->middleware(['web','tenancy','signed']);

Route::view('/404', 'errors.404')->name('404');



//Route::name('filament.')
//    ->group(function () {
//        foreach (Filament::getPanels() as $panel) {
//            $panelId = $panel->getId();
//
//                        Route::name('auth.')->group(function () use ($panel) {
//
//                                Route::get('invitation_register', Register::class)
//                                    ->middleware('signed')
//                                    ->name('user_register');
//                        });
//
//
//
//
//        }
//    });
