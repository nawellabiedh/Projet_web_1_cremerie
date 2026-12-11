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

// Compte client
Route::get('/account', 'AccountController@index');
Route::get('/account/edit', 'AccountController@edit');
Route::post('/account/update', 'AccountController@update');

// Modifier le mot de passe
Route::get('/account/password', 'AccountController@password');
Route::post('/account/password', 'AccountController@updatePassword');

// Supprimer le compte
Route::get('/account/delete', 'AccountController@confirmDelete');
Route::post('/account/delete', 'AccountController@delete');

// Commandes
Route::get('/account/orders', 'OrderController@index');
Route::get('/account/order', 'OrderController@show');

// Api de ville
Route::post('/api/cities', 'Api\CityApiController@index');

Route::dispatch();