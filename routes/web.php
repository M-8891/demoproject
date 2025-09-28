<?php

use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\ManagerController;
use App\Http\Controllers\admin\StudentController;
use App\Http\Controllers\admin\BatchController;
use App\Http\Controllers\admin\FeeController;
use App\Http\Controllers\admin\GallaryController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\admin\CustomerController;
use Illuminate\Support\Facades\Route;

use function Laravel\Prompts\form;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// for admin user create
Route::get('form', [LoginController::class, 'form'])->name('auth-form');
Route::post('form', [LoginController::class, 'form'])->name('auth-form-post');

// for admin login
Route::get('login', [LoginController::class, 'login'])->name('auth-login');
Route::post('login', [LoginController::class, 'login'])->name('auth-login-post');

// for admin logout
Route::get('logout', [LoginController::class, 'logout'])->name('auth-logout');








Route::middleware(['auth'])->group(function () {

    Route::get('admin/dashbaord', [DashboardController::class, 'index'])->name('admin-dashboard');


    // for students routes


    Route::get('admin/students', [StudentController::class, 'index'])->name('students-view');
    Route::get('admin/students/add', [StudentController::class, 'add'])->name('create-students');
    Route::get('admin/students/edit/{id?}', [StudentController::class, 'edit'])->name('update-students');
    Route::post('admin/students/add', [StudentController::class, 'add'])->name('create-students-post');
    Route::post('admin/students/edit/{id?}', [StudentController::class, 'edit'])->name('update-students-post');
    Route::get('admin/students/delete/{id?}', [StudentController::class, 'delete'])->name('delete-students');
    Route::get('admin/students/status/{id?}/{status?}', [StudentController::class, 'changestatus'])->name('update-students-status');



    // for fees data add
    Route::get('admin/fees', [FeeController::class, 'index'])->name('fees-view');
    Route::get('admin/fees/add', [FeeController::class, 'add'])->name('create-fees');
    Route::get('admin/fees/edit/{id?}', [FeeController::class, 'edit'])->name('update-fees');
    Route::post('admin/fees/add', [FeeController::class, 'add'])->name('create-fees-post');
    Route::post('admin/fees/edit/{id?}', [FeeController::class, 'edit'])->name('update-fees-post');
    Route::get('admin/fees/delete/{id?}', [FeeController::class, 'delete'])->name('delete-fees');

    // for batch routes
    Route::get('admin/batches', [BatchController::class, 'index'])->name('batches-view');
    Route::get('admin/batches/add', [BatchController::class, 'add'])->name('create-batches');
    Route::get('admin/batches/edit/{id?}', [BatchController::class, 'edit'])->name('update-batches');

    Route::post('admin/batches/add', [BatchController::class, 'add'])->name('create-batches-post');
    Route::post('admin/batches/edit/{id?}', [BatchController::class, 'edit'])->name('update-batches-post');
    Route::get('admin/batches/delete/{id?}', [BatchController::class, 'delete'])->name('delete-batches');

    // for customers route

    Route::get('admin/customers', [CustomerController::class, 'index'])->name('customers-view');

    Route::get('admin/customers/add', [CustomerController::class, 'add'])->name('create-customers');
    Route::post('admin/customers/add', [CustomerController::class, 'add'])->name('create-customers-post');

    Route::get('admin/customers/edit/{id?}', [CustomerController::class, 'edit'])->name('update-customers');
    Route::post('admin/customers/edit/{id?}', [CustomerController::class, 'edit'])->name('update-customers-post');
    Route::get('admin/customers/status/{id?}/{status?}', [CustomerController::class, 'changestatus'])->name('update-customers-status');

    Route::get('admin/customers/showcustomerimages/{id?}', [CustomerController::class, 'view'])->name('customergalary-view');

    Route::get('admin/customers/deleteotherimg/{id?}', [CustomerController::class, 'otherimagedelete'])->name('other-Image-delete');
    Route::get('admin/customers/delete/{id?}', [CustomerController::class, 'delete'])->name('delete-customers');


    // for students routes
    Route::get('admin/gallary', [GallaryController::class, 'index'])->name('gallary-view');

    Route::get('admin/gallary/add', [GallaryController::class, 'add'])->name('create-gallary');
    Route::post('admin/gallary/add', [GallaryController::class, 'add'])->name('create-gallary-post');

    Route::get('admin/gallary/edit/{id?}', [GallaryController::class, 'edit'])->name('update-gallary');
    Route::post('admin/gallary/edit/{id?}', [GallaryController::class, 'edit'])->name('update-gallary-post');

    Route::get('admin/gallary/showotherimage/{id?}', [GallaryController::class, 'view'])->name('gallaries-view');



    Route::get('admin/gallary/deleteotherimg/{id?}', [GallaryController::class, 'otherimagedelete'])->name('otherImage-delete');


    Route::get('admin/gallary/delete/{id?}', [GallaryController::class, 'delete'])->name('delete-gallary');


    Route::get('admin/gallary/status/{id?}/{status?}', [GallaryController::class, 'updatestatus'])->name('update-status');

   });



