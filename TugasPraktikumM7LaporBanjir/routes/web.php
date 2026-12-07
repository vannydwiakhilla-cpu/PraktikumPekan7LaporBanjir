<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LaporanBanjirController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;


Route::redirect("/", "/lapor");
Route::get("/lapor", [LaporanBanjirController::class, "form"])->name("lapor.form");
Route::post("/lapor", [LaporanBanjirController::class, "kirim"])->name("lapor.kirim"); 
Route::get("/lapor/konfirmasi", [LaporanBanjirController::class, "konfirmasi"])->name("lapor.konfirmasi");
Route::get("/tentang", [LaporanBanjirController::class, "tentang"])->name("tentang");


Route::middleware("guest")->group(function () {
    Route::get("/register", [RegisterController::class, "create"])->name("register");
    Route::post("/register", [RegisterController::class, "store"]);
    Route::get("/login", [LoginController::class, "create"])->name("login");
    Route::post("/login", [LoginController::class, "store"]);
});


Route::middleware("auth")->group(function () {
    Route::resource("laporan", LaporanController::class)->except(["create", "store"]);

    Route::get("/profil", [ProfilController::class, "show"])->name("profil");
    Route::post("/logout", [LoginController::class, "destroy"])->name("logout");
});
