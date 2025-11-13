// routes/web.php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Solo rutas que devuelvan HTML (Blade), no APIs