<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/
// frontend route
Route::get('', 'FeHomeController@index');
Route::get('judul', 'FeJudulController@index');
Route::get('sign-in', 'Auth\AuthController@getLogin');
Route::get('sign-out', 'Auth\AuthController@getLogout');
Route::get('home', function ()
{
	return redirect('/e-admin');
});
Route::get('judul/createindex', 'FeJudulController@create_index');
Route::get('judul/count-weight', 'FeJudulController@count_weight');
Route::get('judul/vector', 'FeJudulController@vector_lenght');
// Route::get('judul/{search}', 'FeJudulController@search');
Route::get('judul/detail/{id}', 'FeJudulController@detail');

// backend route
Route::group(['prefix' => 'e-admin', 'middleware' => 'auth'], function()
{
	Route::get('/', 'BeDashboardController@index');
	Route::get('judul', 'BeJudulController@index');
	Route::get('judul/add/', 'BeJudulController@add');
	Route::get('judul/edit/{id}', 'BeJudulController@edit');
	Route::get('judul/detail/{id}', 'BeJudulController@detail');
	Route::post('judul/submit', 'BeJudulController@submit');
	Route::post('judul/del', 'BeJudulController@del');
	Route::resource('administrator', 'BeAdministratorController');
});


Route::controllers([
	'auth' => 'Auth\AuthController',
	'password' => 'Auth\PasswordController',
]);
