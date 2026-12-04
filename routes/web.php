<?php

use App\Routes\Route;


Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index');

// Se connecter
Route::get('/login', 'AuthController@create');
Route::post('/login', 'AuthController@store');
Route::get('/logout', 'AuthController@delete');

// Créer un compte
Route::get('/register', 'UserController@register');
Route::post('/register', 'UserController@storeRegister');

Route::dispatch();