<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->group(function () {
    Route::get('/students', 'StudentController@index');
    Route::post('/students', 'StudentController@store');
    Route::post('/students/{id}', 'StudentController@update');
    Route::post('/students/{id}/delete', 'StudentController@destroy');

    Route::get('/teachers', 'TeacherController@index');
    Route::post('/teachers', 'TeacherController@store');
    Route::post('/teachers/{id}', 'TeacherController@update');
    Route::post('/teachers/{id}/delete', 'TeacherController@destroy');

    Route::get('/subjects', 'SubjectController@index');
    Route::post('/subjects', 'SubjectController@store');
    Route::post('/subjects/{id}', 'SubjectController@update');
    Route::post('/subjects/{id}/delete', 'SubjectController@destroy');

    Route::get('/fees', 'FeesController@index');
    Route::post('/fees', 'FeesController@store');
    Route::post('/fees/{id}', 'FeesController@update');
    Route::post('/fees/{id}/delete', 'FeesController@destroy');

    Route::get('/attendance', 'AttendanceController@index');
    Route::post('/attendance', 'AttendanceController@store');
    Route::post('/attendance/{id}', 'AttendanceController@update');
    Route::post('/attendance/{id}/delete', 'AttendanceController@destroy');
});

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
