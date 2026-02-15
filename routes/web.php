<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\MarchantController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\UserController;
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
Route::get('/', function () {
    return view('welcome');
});
*/



Route::controller(PagesController::class)->group(function () {
    Route::get('/','index');
    Route::get('/connexion','connexion')->name('connexion');
    Route::get('/inscription','inscription');
    Route::post('modification/motPasse','forgetPassword');
    Route::get('/password','password');
    Route::get('/evenement/{token_lien}','evenementTrue');
    Route::get('/evenement','evenementFalse');
    Route::post('/save/participant','saveparticipant');
});

Route::controller(UserController::class)->group(function () {
    Route::post('/save/profil','saveProfil');
    Route::post('/save/password','savePassword');
    Route::post('/updade/img/profile','updateImgProfile');

    Route::prefix('authentification')
        ->group(function () {
            Route::get('/confirm/{id}/{token}','confirm')->name('confirm');
            Route::post('/register','register');
            Route::get('/logout_user','logout')->name('logout');
            Route::post('/login','login')->name('login');
        });

});

//Route::controller(RegisterController::class)
//    ->prefix('authentification')
//    ->group(function () {
//    Route::get('/confirm/{id}/{token}','confirm')->name('confirm');
//    Route::post('/register','register');
//    Route::get('/logout_user','logout')->name('logout');
//    });


//Route::controller(LoginController::class)
//    ->prefix('authentification')
//    ->group(function () {
//    Route::post('/login','login');
//});


Route::middleware('auth')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/administrateur','index')->name('admin');
        Route::get('/admin/createListe','createListe');
        Route::post('/admin/save/evenement','saveEvent');
        Route::get('/admin/profil','profil');
        Route::get('/admin/passeword','passeword');
        Route::post('/admin/delet/link','deletLink');
        Route::get('/admin/listpdf/participant/{matricule}','listparticipantPdf');
});

Route::middleware('auth')
    ->controller(MarchantController::class)
    ->group(function () {
        Route::get('/marchant','index')->name('marchant');
        Route::post('/marchant/save/evenement','saveEvent');
        Route::get('/createListe','createListe');
        Route::get('/profil','profil');
        Route::get('/passeword','passeword');
        Route::post('/save/evenement','saveEvent');
        Route::post('/delet/link','deletLink');
        Route::get('/listpdf/participant/{matricule}','listparticipantPdf');
        Route::get('/listexcel/participant/{matricule}','listparticipantExcel');

    });


