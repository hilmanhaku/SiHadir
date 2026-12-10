<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\LearningMaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportCardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScheduleAnnouncementController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentImportController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeachingJournalController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::get('/login', [AuthController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'store'])->name('login.store')->middleware('guest');
Route::get('/register', [AuthController::class, 'register'])->name('register.create')->middleware('guest');
Route::post('/register', [AuthController::class, 'storeRegistration'])->name('register.store')->middleware('guest');
Route::get('/request-password-reset', [AuthController::class, 'requestPasswordReset'])->name('password-reset-request.create')->middleware('guest');
Route::post('/request-password-reset', [AuthController::class, 'storePasswordResetRequest'])->name('password-reset-request.store')->middleware('guest');
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/dashboard', function () {
        return auth()->user()->isStudent()
            ? redirect()->route('student.portal')
            : app(DashboardController::class)();
    })->name('dashboard');
    Route::middleware('student')->prefix('student')->name('student.')->group(function () {
        Route::get('/', [StudentPortalController::class, 'index'])->name('portal');
        Route::get('/attendance', [StudentPortalController::class, 'attendance'])->name('attendance');
        Route::post('/attendance', [StudentPortalController::class, 'storeAttendance'])->name('attendance.store');
        Route::get('/qr', [StudentPortalController::class, 'qr'])->name('qr');
        Route::get('/e-learning', [StudentPortalController::class, 'eLearning'])->name('e-learning');
        Route::get('/report-card', [ReportCardController::class, 'student'])->name('report-card');
        Route::get('/materials/{material}/download', [LearningMaterialController::class, 'download'])->name('materials.download');
        Route::post('/materials/{material}/submit', [AssignmentController::class, 'store'])->name('assignments.store');
        Route::get('/assignments/{submission}/download', [AssignmentController::class, 'download'])->name('assignments.download');
    });
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::post('/attendance/scan', [AttendanceController::class, 'scan'])->name('attendance.scan')->middleware('throttle:60,1');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/create', [AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::delete('/attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy')->middleware('admin');
    Route::get('/reports', ReportController::class)->name('reports.index');
    Route::middleware('staff')->group(function () {
        Route::get('/grades', [GradeController::class, 'index'])->name('grades.index');
        Route::post('/grades', [GradeController::class, 'store'])->name('grades.store');
        Route::get('/grades/report', [GradeController::class, 'report'])->name('grades.report');
        Route::get('/materials', [LearningMaterialController::class, 'index'])->name('materials.index');
        Route::post('/materials', [LearningMaterialController::class, 'store'])->name('materials.store');
        Route::put('/materials/{material}', [LearningMaterialController::class, 'update'])->name('materials.update');
        Route::delete('/materials/{material}', [LearningMaterialController::class, 'destroy'])->name('materials.destroy');
        Route::get('/materials/{material}/download', [LearningMaterialController::class, 'download'])->name('materials.download');
        Route::get('/materials/report', [LearningMaterialController::class, 'report'])->name('materials.report');
        Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
        Route::post('/assignments/{submission}/grade', [AssignmentController::class, 'grade'])->name('assignments.grade');
        Route::get('/assignments/{submission}/download', [AssignmentController::class, 'download'])->name('assignments.download');
        Route::post('/material-categories', [LearningMaterialController::class, 'storeCategory'])->name('material-categories.store');
        Route::delete('/material-categories/{category}', [LearningMaterialController::class, 'destroyCategory'])->name('material-categories.destroy');
        Route::get('/schedules', [ScheduleAnnouncementController::class, 'index'])->name('schedules.index');
        Route::post('/schedules', [ScheduleAnnouncementController::class, 'storeSchedule'])->name('schedules.store');
        Route::delete('/schedules/{schedule}', [ScheduleAnnouncementController::class, 'destroySchedule'])->name('schedules.destroy');
        Route::post('/announcements', [ScheduleAnnouncementController::class, 'storeAnnouncement'])->name('announcements.store');
        Route::delete('/announcements/{announcement}', [ScheduleAnnouncementController::class, 'destroyAnnouncement'])->name('announcements.destroy');
        Route::get('/journals', [TeachingJournalController::class, 'index'])->name('journals.index');
        Route::post('/journals', [TeachingJournalController::class, 'store'])->name('journals.store');
        Route::get('/journals/report', [TeachingJournalController::class, 'report'])->name('journals.report');
        Route::get('/report-cards', [ReportCardController::class, 'index'])->name('report-cards.index');
    });

    Route::middleware('admin')->group(function () {
        Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::post('/students/import', [StudentImportController::class, 'store'])->name('students.import');
        Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

        Route::get('/classrooms', [ClassroomController::class, 'index'])->name('classrooms.index');
        Route::post('/classrooms', [ClassroomController::class, 'store'])->name('classrooms.store');
        Route::put('/classrooms/{classroom}', [ClassroomController::class, 'update'])->name('classrooms.update');
        Route::delete('/classrooms/{classroom}', [ClassroomController::class, 'destroy'])->name('classrooms.destroy');

        Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
        Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
        Route::put('/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
        Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::patch('/account-requests/{accountRequest}', [UserController::class, 'updateAccountRequest'])->name('account-requests.update');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
