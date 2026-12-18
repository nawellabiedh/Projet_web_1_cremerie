<?php

use App\Routes\Route;

// ---------------------------------------------------------------------
//  Accueil
// ---------------------------------------------------------------------
Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index');

// ---------------------------------------------------------------------
//  API
// ---------------------------------------------------------------------
Route::get('/api/stores', 'Api\\StoreApiController@index');
Route::post('/api/cities', 'Api\\CityApiController@index');
Route::post('/api/account/password/validate', 'Api\PasswordApiController@validate');

// ---------------------------------------------------------------------
//  Comptes
// ---------------------------------------------------------------------
Route::get('/login', 'AuthController@create');
Route::post('/login', 'AuthController@store');
Route::get('/logout', 'AuthController@delete');
Route::post('/logout', 'AuthController@delete');

Route::get('/register', 'UserController@register');
Route::post('/register', 'UserController@storeRegister');

Route::get('/account', 'AccountController@index');
Route::get('/account/edit', 'AccountController@edit');
Route::post('/account/update', 'AccountController@update');

Route::get('/account/password', 'AccountController@password');
Route::post('/account/password', 'AccountController@updatePassword');

Route::get('/account/delete', 'AccountController@confirmDelete');
Route::post('/account/delete', 'AccountController@delete');

// ---------------------------------------------------------------------
//  Commandes
// ---------------------------------------------------------------------
Route::get('/account/orders', 'OrderController@index');
Route::get('/account/order', 'OrderController@show');
Route::post('/shops/{id}/orders', 'OrderController@store');

// ---------------------------------------------------------------------
//  Crèmeries
//
//  L'ordre compte : les adresses fixes sont déclarées avant celles qui
//  contiennent un {id}, sinon /shops/favorites serait pris pour une fiche.
// ---------------------------------------------------------------------
Route::get('/shops/favorites', 'FavoriteController@index');
Route::get('/shops/owned', 'ShopController@owned');

Route::get('/shops/create', 'ShopController@create');
Route::post('/shops/create', 'ShopController@store');

Route::get('/shops/{id}/edit', 'ShopController@edit');
Route::post('/shops/{id}/edit', 'ShopController@update');
Route::post('/shops/{id}/delete', 'ShopController@delete');

Route::post('/shops/{id}/favorites', 'FavoriteController@toggle');
Route::post('/shops/{id}/reviews', 'ReviewController@store');

Route::get('/shops/{id}', 'ShopController@show');

Route::dispatch();
