<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\PayrollComponentController;
use App\Http\Controllers\AdminITController;

// 🚨 IMPORT SATPAM PINTAR KITA DI SINI:
use App\Http\Middleware\CheckRole;

Route::get('/', function () {
    return redirect('/login');
});

// ==========================================
// ⚪ RUTE GUEST (Belum Login)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ==========================================
// 🟢 RUANGAN UMUM (Semua Pegawai & Dosen Bisa Akses)
// ==========================================
Route::middleware('auth')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', function () { return view('employee.dashboard'); })->name('dashboard');
    Route::get('/employee/dashboard', function () { return view('employee.dashboard'); })->name('employee.dashboard');
    
    // Profil
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/request-otp', [ProfileController::class, 'requestOtp'])->name('profile.password.request');
    Route::get('/profile/verify-otp', [ProfileController::class, 'otpView'])->name('profile.otp.view');
    Route::post('/profile/verify-otp', [ProfileController::class, 'verifyOtp'])->name('profile.otp.verify');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/resend-otp', [ProfileController::class, 'resendOtp'])->name('profile.otp.resend');
    
    // Absensi
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
    Route::post('/attendance/lembur', [AttendanceController::class, 'checkInLembur'])->name('attendance.lembur');
    Route::post('/attendance/lembur/checkout', [AttendanceController::class, 'checkOutLembur'])->name('attendance.lembur.checkout');
    Route::post('/attendance/mengajar', [AttendanceController::class, 'checkInMengajar'])->name('attendance.mengajar');
    Route::post('/attendance/checkout', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');

    // Cuti Pegawai
    Route::get('/employee/history', [LeaveController::class, 'index'])->name('employee.history');
    Route::post('/employee/history', [LeaveController::class, 'store'])->name('employee.leave.store');
    Route::delete('/employee/leave/{id}', [LeaveController::class, 'destroy'])->name('employee.leave.destroy');

});

// ==========================================
// 🔴 RUANGAN HRD 
// Akses: HRD (2) + Superadmin/IT (1, 8, 9)
// ==========================================
Route::middleware(['auth', CheckRole::class.':1,2,8,9'])->group(function () {
    Route::get('/admin/attendance', [AttendanceController::class, 'indexAdmin'])->name('admin.attendance');
    Route::get('/admin/attendance/export', [AttendanceController::class, 'exportCsv'])->name('admin.attendance.export');
    Route::get('/admin/attendance/validate/{id}/{status}', [AttendanceController::class, 'validateAttendance'])->name('admin.attendance.validate');
    Route::post('/admin/attendance/update/{id}', [AttendanceController::class, 'updateByAdmin'])->name('admin.attendance.update');
    Route::post('/admin/attendance/store-manual', [AttendanceController::class, 'storeManualByAdmin'])->name('admin.attendance.store_manual');
    Route::get('/admin/attendance/summary', [AttendanceController::class, 'rekapBulanan'])->name('admin.attendance.summary');
    
    Route::get('/admin/leave', [LeaveController::class, 'indexAdmin'])->name('admin.leave');
    Route::get('/admin/leave/validate/{id}/{status}', [LeaveController::class, 'validateLeave'])->name('admin.leave.validate');
    
    Route::get('/admin/matkul', [MataKuliahController::class, 'index'])->name('admin.matkul');
    Route::post('/admin/matkul', [MataKuliahController::class, 'store'])->name('admin.matkul.store');
    Route::delete('/admin/matkul/{id}', [MataKuliahController::class, 'destroy'])->name('admin.matkul.destroy');

    Route::get('/admin/employees', [EmployeeController::class, 'index'])->name('admin.employees');
    Route::get('/admin/employees/{id}/timesheet', [EmployeeController::class, 'timesheet'])->name('admin.employees.timesheet');
    Route::post('/admin/employees/store', [EmployeeController::class, 'store'])->name('admin.employees.store');
    Route::post('/admin/employees/{id}/update', [EmployeeController::class, 'update'])->name('admin.employees.update');
    Route::delete('/admin/employees/{id}', [EmployeeController::class, 'destroy'])->name('admin.employees.destroy');
    Route::get('/admin/employees/restore/{id}', [EmployeeController::class, 'restore'])->name('admin.employees.restore');
    Route::delete('/admin/employees/force-delete/{id}', [EmployeeController::class, 'forceDestroy'])->name('admin.employees.force_delete');
});

// ==========================================
// 🟡 RUANGAN KEUANGAN 
// Akses: Keuangan (3) + Superadmin/IT (1, 8, 9)
// ==========================================
Route::middleware(['auth', CheckRole::class.':1,3,8,9'])->group(function () {
    Route::get('/admin/komponen-gaji', [PayrollComponentController::class, 'index'])->name('admin.komponen');
    Route::post('/admin/komponen-gaji', [PayrollComponentController::class, 'store'])->name('admin.komponen.store');
    Route::put('/admin/komponen-gaji/{id}', [PayrollComponentController::class, 'update'])->name('admin.komponen.update');
    Route::delete('/admin/komponen-gaji/{id}', [PayrollComponentController::class, 'destroy'])->name('admin.komponen.destroy');

    Route::get('/admin/payroll', [PayrollController::class, 'index'])->name('admin.payroll');
    Route::post('/admin/payroll/calculate', [PayrollController::class, 'calculate'])->name('admin.payroll.calculate');
    Route::get('/admin/export', [PayrollController::class, 'exportIndex'])->name('export.csv');
    Route::post('/admin/export/download', [PayrollController::class, 'exportCsv'])->name('export.download');
    Route::get('/admin/payroll/slip/{id}', [PayrollController::class, 'printSlip'])->name('admin.payroll.slip');
});

// ==========================================
// 🔵 RUANGAN PIMPINAN
// Akses: Pimpinan (3, 4) + Superadmin/IT (1, 8, 9)
// ==========================================
Route::middleware(['auth', CheckRole::class.':1,3,4,8,9'])->group(function () {
    Route::get('/pimpinan/approval', [ApprovalController::class, 'index'])->name('pimpinan.approval');
    Route::post('/pimpinan/approval/all', [ApprovalController::class, 'approveAll'])->name('pimpinan.approve.all');
});

// ==========================================
// 🟣 RUANGAN KHUSUS ADMIN IT 
// Akses: HANYA Superadmin/IT (1, 8, 9)
// ==========================================
Route::middleware(['auth', CheckRole::class.':1,8,9'])->group(function () {
    Route::get('/admin-it/settings', [AdminITController::class, 'settings'])->name('admin.it.settings');
    Route::post('/admin-it/settings', [AdminITController::class, 'updateSettings'])->name('admin.it.settings.update');
});