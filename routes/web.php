<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DoctorController;
Route::get('/', function () {
    return view('index');
})->name('index');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
Route::get('/forms', function () {
return view('forms');
})->name('forms');
Route::prefix('graduation')->group(function () {
Route::get('/', [StudentController::class, 'graduation'])->name('graduation');
Route::get('/project-data', [StudentController::class, 'projectData'])->name('graduation.project.data');
 Route::post('/project-data', [StudentController::class, 'storeProjectData'])->name('graduation.project.data.store');
Route::get('/project-agreement', [StudentController::class, 'projectAgreement'])->name('graduation.project.agreement');
 Route::post('/project-agreement', [StudentController::class, 'storeProjectAgreement'])->name('graduation.project.agreement.store');
Route::get('/project-meeting', [StudentController::class, 'projectMeeting'])->name('graduation.project.meeting');
 Route::post('/project-meeting', [StudentController::class, 'storeProjectMeeting'])->name('graduation.project.meeting.store');
Route::get('/project-proposal', [StudentController::class, 'projectProposal'])->name('graduation.project.proposal');
 Route::post('/project-proposal', [StudentController::class, 'storeProjectProposal'])->name('graduation.project.proposal.store');
    });
Route::prefix('training')->group(function () {
Route::get('/', [StudentController::class, 'training'])->name('training');
Route::get('/plan', [StudentController::class, 'trainingPlan'])->name('training.plan');
Route::get('/weekly-report', [StudentController::class, 'weeklyReport'])->name('training.weekly.report');
Route::post('/weekly-report', [StudentController::class, 'storeWeeklyReport'])->name('training.weekly.report.store');
    });
Route::prefix('lectures')->group(function () {
Route::get('/', function () {
return view('lectures');
        })->name('lectures');
Route::get('/absence', [StudentController::class, 'absence'])->name('lectures.absence');
Route::post('/absence', [StudentController::class, 'storeAbsence'])->name('lectures.absence.store');
Route::get('/free-course', [StudentController::class, 'freeCourse'])->name('lectures.free.course');
        Route::post('/free-course', [StudentController::class, 'storeFreeCourse'])->name('lectures.free.course.store');
 Route::get('/review-mark', [StudentController::class, 'gradeReview'])->name('lectures.review.mark');
 Route::post('/review-mark', [StudentController::class, 'storeGradeReview'])->name('lectures.review.mark.store');
    });
Route::get('/doctor', [DoctorController::class, 'dashboard'])->name('doctor.dashboard');
    Route::patch('/doctor/{type}/{id}', [DoctorController::class, 'updateSubmissionStatus'])->name('doctor.updateStatus');
});
