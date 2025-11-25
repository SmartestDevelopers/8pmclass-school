<?php

use Illuminate\Support\Facades\Route;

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


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/about', 'HomeController@about')->name('about');
Route::get('/services', 'HomeController@services')->name('services');
Route::get('/contact', 'HomeController@contact')->name('contact');

Route::get('/class', 'HomeController@class')->name('class');
Route::post('/insertclass', 'HomeController@insertclass')->name('insertclass');
Route::get('/deleteclass/{id}', 'HomeController@deleteclass')->name('deleteclass');
Route::post('/class/{id}/delete', 'HomeController@performDelete')->name('class.performDelete');
Route::post('/class/{id}/restore', 'HomeController@restoreclass')->name('class.restore');
Route::get('/editclass/{id}', 'HomeController@editclass')->name('editclass');
Route::post('/updateclass/{id}', 'HomeController@updateclass')->name('updateclass');
Route::post('/class/{id}/versions/{version}/revert', 'HomeController@revertVersion')->name('class.revertVersion');


// Legacy student routes removed in favor of StudentController



Route::get('/teacher', 'TeacherController@index')->name('teacher');
Route::post('/teacher', 'TeacherController@store')->name('teacher.store');
Route::get('/teacher/{id}/edit', 'TeacherController@edit')->name('teacher.edit');
Route::post('/teacher/{id}', 'TeacherController@update')->name('teacher.update');
Route::get('/teacher/{id}/delete', 'TeacherController@confirmDelete')->name('teacher.delete');
Route::post('/teacher/{id}/delete', 'TeacherController@destroy')->name('teacher.destroy');
Route::post('/teacher/{id}/restore', 'TeacherController@restore')->name('teacher.restore');

Route::get('/subject', 'SubjectController@index')->name('subject');
Route::post('/subject', 'SubjectController@store')->name('subject.store');
Route::get('/subject/{id}/edit', 'SubjectController@edit')->name('subject.edit');
Route::post('/subject/{id}', 'SubjectController@update')->name('subject.update');
Route::get('/subject/{id}/delete', 'SubjectController@confirmDelete')->name('subject.delete');
Route::post('/subject/{id}/delete', 'SubjectController@destroy')->name('subject.destroy');
Route::post('/subject/{id}/restore', 'SubjectController@restore')->name('subject.restore');

Route::get('/fees', 'FeesController@index')->name('fees');
Route::post('/fees', 'FeesController@store')->name('fees.store');
Route::get('/fees/{id}/edit', 'FeesController@edit')->name('fees.edit');
Route::post('/fees/{id}', 'FeesController@update')->name('fees.update');
Route::get('/fees/{id}/delete', 'FeesController@confirmDelete')->name('fees.delete');
Route::post('/fees/{id}/delete', 'FeesController@destroy')->name('fees.destroy');
Route::post('/fees/{id}/restore', 'FeesController@restore')->name('fees.restore');

Route::get('/attendance', 'AttendanceController@index')->name('attendance');
Route::post('/attendance', 'AttendanceController@store')->name('attendance.store');
Route::get('/attendance/{id}/edit', 'AttendanceController@edit')->name('attendance.edit');
Route::post('/attendance/{id}', 'AttendanceController@update')->name('attendance.update');
Route::get('/attendance/{id}/delete', 'AttendanceController@confirmDelete')->name('attendance.delete');
Route::post('/attendance/{id}/delete', 'AttendanceController@destroy')->name('attendance.destroy');
Route::post('/attendance/{id}/restore', 'AttendanceController@restore')->name('attendance.restore');

// Students CRUD routes (keep plural path for clarity)
Route::get('/students', 'StudentController@index')->name('student');
Route::post('/students', 'StudentController@store')->name('student.store');
Route::get('/students/{id}/edit', 'StudentController@edit')->name('student.edit');
Route::post('/students/{id}', 'StudentController@update')->name('student.update');
Route::get('/students/{id}/delete', 'StudentController@confirmDelete')->name('student.delete');
Route::post('/students/{id}/delete', 'StudentController@destroy')->name('student.destroy');
Route::post('/students/{id}/restore', 'StudentController@restore')->name('student.restore');

// Redirect legacy path
Route::get('/student', function() { return redirect()->route('student'); });
