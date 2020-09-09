<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Auth::routes();
Route::get('/produtos', 'ControladorProduto@indexView')->Middleware('auth');
Route::get('/categorias', 'ControladorCategoria@index')->Middleware('auth');
Route::get('/categorias/novo', 'ControladorCategoria@create')->Middleware('auth');
Route::post('/categorias', 'ControladorCategoria@store')->Middleware('auth');
Route::get('/categorias/apagar/{id}', 'ControladorCategoria@destroy')->Middleware('auth');
Route::get('/categorias/editar/{id}', 'ControladorCategoria@edit')->Middleware('auth');
Route::post('/categorias/{id}', 'ControladorCategoria@update')->Middleware('auth');



Route::get('/', 'HomeController@index')->name('index')->Middleware('auth');
