<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/hello', function () {
    return response()->json([
        'message' => 'Hello from Laravel API!',
        'status' => 'success'
    ]);
});

Route::post('/user', function (Request $request) {
    return response()->json([
        'Dejhay' => $request->name,
        'dejhay@gmail.com' => $request->email
    ]);
});
