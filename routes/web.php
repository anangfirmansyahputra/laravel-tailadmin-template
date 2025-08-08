<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('index');
});

// For example purpose
Route::prefix('example')->group(function () {
  Route::get('calendar', fn() => view('example.calendar'))->name('example.calendar');
  Route::get('profile', fn() => view('example.profile'))->name('example.profile');
  Route::get('form-elements', fn() => view('example.form-elements'))->name('example.form-elements');
  Route::get('basic-tables', fn() => view('example.basic-tables'))->name('example.basic-tables');
  Route::get('404', fn() => view('example.404'))->name('example.404');
  Route::get('alerts', fn() => view('example.alerts'))->name('example.alerts');
  Route::get('avatars', fn() => view('example.avatars'))->name('example.avatars');
  Route::get('badge', fn() => view('example.badge'))->name('example.badge');
  Route::get('buttons', fn() => view('example.buttons'))->name('example.buttons');
  Route::get('images', fn() => view('example.images'))->name('example.images');
  Route::get('sign-in', fn() => view('example.signin'))->name('example.signin');
  Route::get('sign-up', fn() => view('example.signup'))->name('example.signup');
  Route::get('line-chart', fn() => view('example.line-chart'))->name('example.line-chart');
  Route::get('bar-chart', fn() => view('example.bar-chart'))->name('example.bar-chart');
  Route::get('videos', fn() => view('example.videos'))->name('example.videos');
});
