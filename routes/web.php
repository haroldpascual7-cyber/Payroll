<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\PayrollSlipController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('landing');
})->name('landing');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Employees (Admin/HR only)
    Route::middleware('role:Admin,HR')->group(function () {
        Route::resource('employees', EmployeeController::class)->except(['show']);
    });
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
    
    // Payrolls
    Route::middleware('role:Admin,HR')->group(function () {
        Route::resource('payrolls', PayrollController::class)->except(['index', 'show']);
        Route::get('/payrolls/automation', [PayrollController::class, 'automation'])->name('payrolls.automation');
        Route::post('/payrolls/cycles', [PayrollController::class, 'storeCycle'])->name('payrolls.cycles.store');
        Route::patch('/payrolls/cycles/{cycle}/toggle', [PayrollController::class, 'toggleCycle'])->name('payrolls.cycles.toggle');
        Route::post('/payrolls/runs', [PayrollController::class, 'scheduleRun'])->name('payrolls.runs.schedule');
        Route::post('/payrolls/runs/{run}/process', [PayrollController::class, 'processRun'])->name('payrolls.runs.process');
        Route::patch('/payrolls/runs/{run}/pause', [PayrollController::class, 'pauseRun'])->name('payrolls.runs.pause');
        Route::patch('/payrolls/runs/{run}/resume', [PayrollController::class, 'resumeRun'])->name('payrolls.runs.resume');
        Route::post('/payrolls/runs/{run}/payment-file', [PayrollController::class, 'generatePaymentFile'])->name('payrolls.runs.payment-file');
        Route::post('/payrolls/payment-files/{paymentFile}/retry', [PayrollController::class, 'retryPaymentFile'])->name('payrolls.payment-file.retry');
        Route::get('/payrolls/runs/{run}/payslips', [PayrollSlipController::class, 'downloadRun'])->name('payrolls.runs.payslips');
        // Explicit destroy route to ensure named route exists for delete forms
        Route::delete('/payrolls/{payroll}', [PayrollController::class, 'destroy'])->name('payrolls.destroy');
        Route::post('/payrolls/runs/{run}/mark-paid', [PayrollController::class, 'markRunPaid'])->name('payrolls.runs.mark-paid');
        Route::post('/payrolls/preview', [PayrollController::class, 'preview'])->name('payrolls.preview');
        Route::post('/payrolls/{payroll}/submit-approval', [PayrollController::class, 'submitForApproval'])->name('payrolls.submit-approval');
        Route::post('/payrolls/{payroll}/pay', [PayrollController::class, 'pay'])->name('payrolls.pay');
        Route::post('/payrolls/{payroll}/partial-pay', [PayrollController::class, 'partialPay'])->name('payrolls.partial-pay');
        Route::post('/payrolls/{payroll}/adjustments', [PayrollController::class, 'addAdjustment'])->name('payrolls.adjustments.add');
        Route::post('/payrolls/{payroll}/unlock', [PayrollController::class, 'unlock'])->name('payrolls.unlock');
        Route::post('/payroll-approvals/{approval}/approve', [PayrollController::class, 'approve'])->name('payrolls.approve');
        Route::post('/payroll-approvals/{approval}/reject', [PayrollController::class, 'reject'])->name('payrolls.reject');
        Route::post('/payroll-approvals/bulk/approve', [PayrollController::class, 'bulkApprove'])->name('payrolls.approve.bulk');
        Route::post('/payroll-approvals/bulk/reject', [PayrollController::class, 'bulkReject'])->name('payrolls.reject.bulk');
        Route::get('/payrolls/export/csv', [PayrollController::class, 'exportCsv'])->name('payrolls.export.csv');
    });
    Route::get('/payrolls', [PayrollController::class, 'index'])->name('payrolls.index');
    Route::get('/payrolls/{payroll}', [PayrollController::class, 'show'])->name('payrolls.show');
    Route::get('/payrolls/{payroll}/slip', [PayrollSlipController::class, 'show'])->name('payrolls.slip');
    Route::get('/payrolls/{payroll}/download', [PayrollSlipController::class, 'download'])->name('payrolls.download');
    
    // Attendances
    Route::middleware('role:Admin,HR')->group(function () {
        Route::resource('attendances', AttendanceController::class)->except(['index', 'create', 'store', 'show']);
        Route::get('/attendances/import', [AttendanceController::class, 'import'])->name('attendances.import');
        Route::post('/attendances/import', [AttendanceController::class, 'importStore'])->name('attendances.import.store');
    });
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');
    Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
    Route::get('/attendances/{attendance}', [AttendanceController::class, 'show'])->name('attendances.show');
    
    // Analytics (Admin/HR only)
    Route::middleware('role:Admin,HR')->group(function () {
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/analytics/export-pdf', [AnalyticsController::class, 'exportPdf'])->name('analytics.export-pdf');
        Route::get('/analytics/export-excel', [AnalyticsController::class, 'exportExcel'])->name('analytics.export-excel');
    });
    
    // Chatbot (All authenticated users)
    Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');
    
    // Backups (Admin only)
    Route::middleware('role:Admin')->group(function () {
        Route::resource('backups', BackupController::class)->except(['edit', 'update']);
        Route::get('/backups/{backup}/download', [BackupController::class, 'download'])->name('backups.download');
        Route::post('/backups/{backup}/restore', [BackupController::class, 'restore'])->name('backups.restore');
    });
});
