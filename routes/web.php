<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('frontend.about');
});

Route::get('/courses', function () {
    return view('frontend.courses');
});

Route::get('/blog', function () {
    return view('frontend.blog');
});

Route::get('/contact', function () {
    return view('frontend.contact');
});

// Admin Dashboard
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

// ================= BLOG ROUTES =================
Route::post('/admin/blog/store', [AdminController::class, 'storeBlog'])
    ->name('admin.blog.store');

Route::delete('/admin/blog/delete/{id}', [AdminController::class, 'destroyBlog'])
    ->name('admin.blog.destroy');


// ================= COURSE ROUTES =================
Route::post('/admin/course/store', [AdminController::class, 'storeCourse'])
    ->name('admin.course.store');

Route::delete('/admin/course/delete/{id}', [AdminController::class, 'destroyCourse'])
    ->name('admin.course.destroy');


// ================= TEACHER ROUTES =================
Route::post('/admin/teacher/store', [AdminController::class, 'storeTeacher'])
    ->name('admin.teacher.store');

Route::delete('/admin/teacher/delete/{id}', [AdminController::class, 'destroyTeacher'])
    ->name('admin.teacher.destroy');

