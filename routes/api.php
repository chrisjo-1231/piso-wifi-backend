<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SessionController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/sessions', [SessionController::class, 'index']);


// GET ALL VOUCHERS
Route::get('/vouchers', function () {

    return response()->json([

        [
            "code" => "ABC123",
            "minutes" => 60,
            "time" => "1 hour"
        ],

        [
            "code" => "XYZ789",
            "minutes" => 120,
            "time" => "2 hours"
        ]

    ]);
});


// CONNECT API
Route::post('/connect', function (Request $request) {

    $code = $request->code;

    $vouchers = [

        [
            "code" => "ABC123",
            "minutes" => 60,
            "time" => "1 hour"
        ],

        [
            "code" => "XYZ789",
            "minutes" => 120,
            "time" => "2 hours"
        ]
    ];

    foreach ($vouchers as $voucher) {

        if ($voucher['code'] == $code) {

            return response()->json([

    "success" => true,
    "message" => "Internet Access Granted",
    "minutes" => $voucher['minutes']

]);
        }
    }
return response()->json([

    "success" => false,
    "message" => "Invalid Voucher",
    "minutes" => 0

]);
});