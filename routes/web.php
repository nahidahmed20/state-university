<?php

use Mews\Captcha\Captcha;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\backend\OfferedCourse;
use App\Http\Controllers\backend\HomeController;
use App\Http\Controllers\backend\AdminController;
use App\Http\Controllers\backend\CourseController;
use App\Http\Controllers\backend\ResultController;
use App\Http\Controllers\backend\PaymentController;
use App\Http\Controllers\backend\StudentController;
use App\Http\Controllers\backend\TeacherController;
use App\Http\Controllers\backend\FeeSetupController;
use App\Http\Controllers\frontend\ContactController;
use App\Http\Controllers\backend\CourseListContrller;
use App\Http\Controllers\frontend\FrontendController;
use App\Http\Controllers\backend\EnrollmentController;
use App\Http\Controllers\backend\PaymentInfoController;
use App\Http\Controllers\backend\NotificationController;
use App\Http\Controllers\backend\OfferedCourseController;

Route::get('/', [FrontendController::class, 'index'])->name('frontend.home');
Route::get('/sign-up', [FrontendController::class, 'create'])->name('student.register');
Route::post('/register-student', [FrontendController::class, 'store'])->name('register.student');
Route::get('sign-in',[FrontendController::class,'signIn'])->name('student.signin');
Route::post('log-in',[FrontendController::class,'logIn'])->name('student.login');
Route::get('about-us', [FrontendController::class, 'aboutUs'])->name('about.us');
Route::get('contact-us', [FrontendController::class, 'contactUs'])->name('contact.us');
Route::resource('contacts', ContactController::class);
Route::get('/captcha', function () {
    return captcha_src('easy');
});


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/my-profile',[HomeController::class,'profile'])->name('my.profile');
    Route::resource('students', StudentController::class);
    Route::get('/students/show/{id}', [StudentController::class, 'show']);
    Route::get('/application-students',[StudentController::class,'applicationStudents'])->name('application.students');
    Route::get('/application-student/edit/{id}',[StudentController::class,'editApplicationStudent'])->name('application_student.edit');
    Route::get('/application-student/delete/{id}',[StudentController::class,'deleteApplicationStudent'])->name('application_student.delete');
    Route::post('/application-student/update/{id}',[StudentController::class,'updateApplicationStudent'])->name('aplication.sudent.update');
    Route::post('students/import', [StudentController::class, 'import'])->name('students.import');

    Route::resource('admins', AdminController::class);

    Route::get('/get-student-id/{id}', [StudentController::class, 'getStudentId']);

    Route::get('/get-student/{id}', [EnrollmentController::class, 'getStudentId']);

    Route::get('/all-contacts',[ContactController::class,'allContact'])->name('contacts.allContact');

    Route::resource('offered-courses',OfferedCourseController::class);

    Route::resource('teachers',TeacherController::class);

    Route::resource('courses',CourseController::class);
    Route::post('courses/import', [CourseController::class, 'import'])->name('courses.import');
    Route::get('/get-course-details/{id}', [CourseController::class, 'getCourseDetails']);
    Route::get('/get-courses', [CourseController::class, 'getCoursesBySemesterYear'])->name('courses.bySemesterYear');
    Route::get('/get-courses-by-year-semester', [CourseController::class, 'getCourses'])->name('get.courses.by.year.semester');

    Route::get('/enrollments/total-credit', [EnrollmentController::class, 'getTotalCredit']);
    
    // routes/web.php
    Route::post('/repayments/store', [PaymentController::class, 'repaymentStore'])->name('repayments.store');

    Route::resource('fee-setups',FeeSetupController::class);

    Route::resource('payment-infos',PaymentInfoController::class);

    Route::resource('payments',PaymentController::class);
    Route::post('payments/import', [PaymentController::class, 'import'])->name('payments.import');

    Route::resource('results',ResultController::class);
    Route::post('results/import', [ResultController::class, 'import'])->name('results.import');
    
    Route::resource('notifications',NotificationController::class);
    Route::resource('enrollments',EnrollmentController::class);
    Route::post('enrollments/import', [EnrollmentController::class, 'import'])->name('enrollments.import');

    // web.php
    Route::get('/students/search', [StudentController::class, 'search'])->name('students.search');


    Route::get('/get-my-courses', [ResultController::class, 'getCourses']);

});

Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/student/dashboard', [FrontendController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/student/profile', [FrontendController::class, 'studentProfile'])->name('student.profile');
    Route::post('/student/profile/update', [FrontendController::class, 'studentProfileUpdate'])->name('student-profile.update');
    Route::get('/student/logout',[FrontendController::class,'logout'])->name('student.logout');

    Route::get('student/enrolled-courses',[FrontendController::class,'enrolledCourses'])->name('student.enrolled-courses');
    Route::get('student/payment',[FrontendController::class,'payment'])->name('student.payment');
    Route::get('student/result',[FrontendController::class,'result'])->name('student.result');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
