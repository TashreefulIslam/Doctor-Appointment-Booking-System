<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('pages.about');
});

Route ::get('/login', function () {
    return view('pages.login');
})->name('login');



Route::get('/signup',[AuthController::class, 'viewSignup' ]);
Route::post('/signup',[AuthController::class, 'signup' ])->name('signup');

Route::post('/login',[AuthController::class, 'login' ])->name('loginCheck');
Route::get('/logout',[AuthController::class, 'logout' ])->name('logout');
Route::get('/admin-panel',[AdminController::class, 'viewAdmin' ])->name('admin-panel');
Route::get('/admin-panel/user-list',[AdminController::class, 'viewUserList' ])->name('viewUserList');


Route::get('/admin-panel/create-doctor',[DoctorController::class, 'viewCreateDoctorForm' ])->name('viewCreateDoctorForm');
Route::post('/admin-panel/create-doctor',[DoctorController::class, 'createDoctor' ])->name('createDoctor');

Route::get('/admin-panel/doctor-list',[DoctorController::class, 'viewDoctorList'])->name('viewDoctorList');

Route::get('/admin-panel/edit-doctor/{id}', [DoctorController::class, 'viewDoctorEditForm'])->name('viewDoctorEditForm');
Route::get('/admin-panel/delete-doctor/{id}', [DoctorController::class, 'deleteDoctor'])->name('deleteDoctor');
Route::post('/admin-panel/edit-doctor', [DoctorController::class, 'editDoctor'])->name('editDoctor');

Route::post('/create-appointment',[AppointmentController::class, 'createAppointment' ])->name('createAppointment');
Route::get('/admin-panel/appointment-list',[AppointmentController::class, 'appointmentList' ])->name('appointmentList');

Route::get('/my-appointment',[AppointmentController::class, 'my_appointment' ])->name('my_appointment');


Route::get('/admin-panel/appointment-approve/{id}',[AppointmentController::class, 'approveAppointment' ])->name('approveAppointment');
Route::get('/admin-panel/appointment-reject/{id}',[AppointmentController::class, 'rejectAppointment' ])->name('rejectAppointment');
Route::get('/admin-panel/appointment-pending/{id}',[AppointmentController::class, 'pendingAppointment' ])->name('pendingAppointment');
