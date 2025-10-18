<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    $ver = @file_get_contents(base_path('VERSION')) ?: 'unknown';
    return response()->json(['ok' => true, 'version' => trim($ver)]);
});

Route::get('hello', function () {
    return response()->json(['message' => 'Hello, API!']);
});