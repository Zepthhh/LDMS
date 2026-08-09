<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,SeminarController,ApplicationController,NotificationController,PdcFormController,AccomplishmentReportController,CertificateController,AttendanceController,RecommendationController,UserManagementController,EmployeeHistoryController,AnalyticsController,SeminarProgressController,AdminApplicationController,AuditLogController,MyLearningProgressController,HrReportController};
Route::redirect('/','/dashboard');
Route::middleware('guest')->group(function(){Route::get('/login',[AuthController::class,'create'])->name('login');Route::post('/login',[AuthController::class,'store'])->name('login.store');});
Route::middleware('auth')->group(function(){
Route::post('/logout',[AuthController::class,'destroy'])->name('logout'); Route::post('/notifications/read-all',[NotificationController::class,'readAll'])->name('notifications.read-all'); Route::post('/notifications/{notification}/read',[NotificationController::class,'read'])->name('notifications.read');
Route::get('/dashboard',DashboardController::class)->name('dashboard'); Route::resource('seminars',SeminarController::class)->only(['index','create','store','show']); Route::resource('applications',ApplicationController::class)->only(['index','create','store','update']); Route::resource('pdc',PdcFormController::class)->only(['index','create','store','update']); Route::resource('reports',AccomplishmentReportController::class)->only(['index','create','store','update']); Route::resource('certificates',CertificateController::class)->only(['index','create','store','update']);
Route::get('attendance',[AttendanceController::class,'index'])->name('attendance.index');Route::get('attendance/create',[AttendanceController::class,'create'])->name('attendance.create');Route::post('attendance',[AttendanceController::class,'store'])->name('attendance.store');
Route::get('recommendations',[RecommendationController::class,'index'])->name('recommendations.index');Route::post('recommendations/{application}',[RecommendationController::class,'store'])->name('recommendations.store');});
Route::middleware('auth')->group(function(){Route::get('users',[UserManagementController::class,'index'])->name('users.index');Route::put('users/{user}',[UserManagementController::class,'update'])->name('users.update');});
Route::middleware('auth')->get('employee-history',[EmployeeHistoryController::class,'index'])->name('history.index');
Route::middleware('auth')->get('analytics',[AnalyticsController::class,'index'])->name('analytics.index');
Route::middleware('auth')->get('seminar-progress',[SeminarProgressController::class,'index'])->name('progress.index');
Route::middleware('auth')->get('admin-applications/create',[AdminApplicationController::class,'create'])->name('admin-applications.create');
Route::middleware('auth')->post('admin-applications',[AdminApplicationController::class,'store'])->name('admin-applications.store');
Route::middleware('auth')->get('audit-logs',[AuditLogController::class,'index'])->name('audit.index');
Route::middleware('auth')->get('my-progress',[MyLearningProgressController::class,'index'])->name('my-progress.index');
Route::middleware('auth')->get('hr-reports/create',[HrReportController::class,'create'])->name('hr-reports.create');
Route::middleware('auth')->post('hr-reports',[HrReportController::class,'store'])->name('hr-reports.store');
