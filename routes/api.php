<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WalletController;

Route::prefix("members/{memberId}")
    ->whereUuid("memberId")
    ->group(function () {
        Route::get("/balance", [WalletController::class, "getBalance"]);

        Route::post("/deposit", [WalletController::class, "deposit"]);

        Route::post("/withdraw", [WalletController::class, "withdraw"]);
    });
