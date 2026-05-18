<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::post('/webhook-test', function (\Illuminate\Http\Request $request) {
    return response()->json(['status' => 'recebido', 'data' => $request->all()]);
});
