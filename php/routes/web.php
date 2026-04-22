<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response('Laravel service is working', 200)
        ->header('Content-Type', 'text/plain');
});
