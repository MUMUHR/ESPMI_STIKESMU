<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AmiController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FindingController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\RealizationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RtmController;
use App\Http\Controllers\SpmiDocumentController;
use App\Http\Controllers\StandardController;
use Illuminate\Support\Facades\Route;

// Public Landing & Authentication
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/period/switch', [AuthController::class, 'switchPeriod'])->name('period.switch');
    Route::put('/password', [AuthController::class, 'updatePassword'])->name('password.update');

    // Dashboard Mutu (Semua Role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // P1: Penetapan - Dokumen Wajib SPMI & Master Standar
    Route::get('/spmi-documents', [SpmiDocumentController::class, 'index'])->name('spmi-documents.index');
    Route::get('/spmi-documents/{spmiDocument}/download', [SpmiDocumentController::class, 'download'])->name('spmi-documents.download');
    Route::middleware('role:admin_lpm')->group(function () {
        Route::post('/spmi-documents', [SpmiDocumentController::class, 'store'])->name('spmi-documents.store');
        Route::delete('/spmi-documents/{spmiDocument}', [SpmiDocumentController::class, 'destroy'])->name('spmi-documents.destroy');
    });

    Route::get('/standards', [StandardController::class, 'index'])->name('standards.index');
    Route::get('/standards/{standard}', [StandardController::class, 'show'])->name('standards.show');
    Route::middleware('role:admin_lpm')->group(function () {
        Route::post('/standards', [StandardController::class, 'store'])->name('standards.store');
        Route::delete('/standards/{standard}', [StandardController::class, 'destroy'])->name('standards.destroy');
        Route::post('/standards/{standard}/indicators', [StandardController::class, 'storeIndicator'])->name('standards.indicators.store');
        Route::put('/indicators/{indicator}', [StandardController::class, 'updateIndicator'])->name('indicators.update');
        Route::delete('/indicators/{indicator}', [StandardController::class, 'destroyIndicator'])->name('indicators.destroy');
    });

    // P2: Pelaksanaan & Repositori Eviden Hybrid
    Route::get('/pelaksanaan', [RealizationController::class, 'index'])
        ->middleware('role:admin_lpm,auditee,pimpinan')
        ->name('realizations.index');
    Route::get('/evidences/{evidence}/download', [RealizationController::class, 'downloadEvidence'])->name('evidences.download');
    Route::middleware(['role:admin_lpm,auditee', 'cycle.open'])->group(function () {
        Route::post('/pelaksanaan/{indicator}/save', [RealizationController::class, 'save'])->name('realizations.save');
        Route::post('/pelaksanaan/{indicator}/evidences', [RealizationController::class, 'storeEvidence'])->name('evidences.store');
        Route::delete('/evidences/{evidence}', [RealizationController::class, 'destroyEvidence'])->name('evidences.destroy');
    });

    // E: Evaluasi Diri & Audit Mutu Internal (AMI)
    Route::get('/ami/schedules', [AmiController::class, 'schedules'])->name('ami.schedules.index');
    Route::middleware('role:admin_lpm')->group(function () {
        Route::post('/ami/schedules', [AmiController::class, 'storeSchedule'])->name('ami.schedules.store');
        Route::delete('/ami/schedules/{schedule}', [AmiController::class, 'destroySchedule'])->name('ami.schedules.destroy');
    });

    Route::middleware('role:admin_lpm,auditee')->group(function () {
        Route::get('/ami/evaluasi-diri', [AmiController::class, 'selfEvaluation'])->name('ami.self-eval.index');
        Route::post('/ami/evaluasi-diri/{indicator}', [AmiController::class, 'saveSelfEvaluation'])
            ->middleware('cycle.open')
            ->name('ami.self-eval.save');
    });

    Route::middleware('role:admin_lpm,auditor')->group(function () {
        Route::get('/ami/assessments', [AmiController::class, 'assessmentsIndex'])->name('ami.assessments.index');
        Route::get('/ami/assessments/{schedule}', [AmiController::class, 'assessSchedule'])->name('ami.assessments.show');
        Route::post('/ami/assessments/{schedule}/{indicator}', [AmiController::class, 'saveAssessment'])
            ->middleware('cycle.open')
            ->name('ami.assessments.save');
        Route::post('/ami/assessments/{schedule}/finalize', [AmiController::class, 'finalizeSchedule'])
            ->middleware('cycle.open')
            ->name('ami.assessments.finalize');
    });

    // P3: Pengendalian - Temuan Audit & RTL
    Route::get('/findings', [FindingController::class, 'index'])->name('findings.index');
    Route::get('/findings/rtl/{followUpPlan}/proof', [FindingController::class, 'downloadProof'])->name('findings.rtl.proof');
    Route::post('/findings/{assessment}', [FindingController::class, 'store'])
        ->middleware(['role:admin_lpm,auditor', 'cycle.open'])
        ->name('findings.store');
    Route::post('/findings/{finding}/rtl', [FindingController::class, 'storeRtl'])
        ->middleware(['role:admin_lpm,auditee', 'cycle.open'])
        ->name('findings.rtl.store');
    Route::post('/findings/{finding}/verify', [FindingController::class, 'verify'])
        ->middleware(['role:admin_lpm,auditor', 'cycle.open'])
        ->name('findings.verify');

    // P4: Peningkatan - Arsip RTM & Duplikasi Standar
    Route::get('/rtm', [RtmController::class, 'index'])->name('rtm.index');
    Route::get('/rtm/{rtmArchive}/download', [RtmController::class, 'downloadMinutes'])->name('rtm.download');
    Route::middleware('role:admin_lpm')->group(function () {
        Route::post('/rtm', [RtmController::class, 'store'])->name('rtm.store');
        Route::post('/rtm/clone-period', [RtmController::class, 'clonePeriod'])->name('rtm.clone-period');
    });

    // Laporan & Export PDF / Excel
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf/achievement', [ReportController::class, 'pdfAchievement'])->name('reports.pdf.achievement');
    Route::get('/reports/pdf/findings', [ReportController::class, 'pdfFindings'])->name('reports.pdf.findings');
    Route::get('/reports/pdf/berita-acara/{schedule}', [ReportController::class, 'pdfBeritaAcara'])->name('reports.pdf.berita-acara');
    Route::get('/reports/excel/achievement', [ReportController::class, 'excelAchievement'])->name('reports.excel.achievement');
    Route::get('/reports/excel/findings', [ReportController::class, 'excelFindings'])->name('reports.excel.findings');

    // Administrasi Pengguna, Unit Kerja & Periode (Admin/LPM)
    Route::prefix('admin')->name('admin.')->middleware('role:admin_lpm')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle');
        Route::post('/units', [AdminController::class, 'storeUnit'])->name('units.store');
        Route::post('/periods', [AdminController::class, 'storePeriod'])->name('periods.store');
        Route::put('/periods/{period}/stage', [AdminController::class, 'updatePeriodStage'])->name('periods.stage');
    });
});
