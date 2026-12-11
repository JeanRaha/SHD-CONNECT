<?php

use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\DisplacementController;
use App\Http\Controllers\EmergencyReportController;
use App\Http\Controllers\HouseholdController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard/beneficiaries', [BeneficiaryController::class, 'index'])->name('beneficiary.index');
    Route::get('dashboard/beneficiaries/create', [BeneficiaryController::class, 'create'])->name('beneficiary.create');
    Route::post('dashboard/beneficiaries', [BeneficiaryController::class, 'store'])->name('beneficiary.store');
    Route::get('dashboard/beneficiaries/{beneficiary}', [BeneficiaryController::class, 'show'])->name('beneficiary.show');
    Route::patch('dashboard/beneficiaries/{beneficiary}', [BeneficiaryController::class, 'update'])->name('beneficiary.update');
    Route::post('dashboard/beneficiaries/{beneficiary}/fast-id', [BeneficiaryController::class, 'generateFastId'])->name('beneficiary.fast-id.generate');
    Route::post('dashboard/beneficiary-fast-id/lookup', [BeneficiaryController::class, 'lookupFastId'])->name('beneficiary.fast-id.lookup');

    Route::get('dashboard/displacements', [DisplacementController::class, 'index'])->name('displacement.index');
    Route::post('dashboard/displacements', [DisplacementController::class, 'store'])->name('displacement.store');

    Route::get('dashboard/emergency-reports', [EmergencyReportController::class, 'index'])->name('emergencyreport.index');
    Route::post('dashboard/emergency-reports', [EmergencyReportController::class, 'store'])->name('emergencyreport.store');
    Route::patch('dashboard/emergency-reports/{emergencyReport}', [EmergencyReportController::class, 'update'])->name('emergencyreport.update');

    Route::get('dashboard/households', [HouseholdController::class, 'index'])->name('household.index');
    Route::get('dashboard/households/create', [HouseholdController::class, 'create'])->name('household.create');
    Route::post('dashboard/households', [HouseholdController::class, 'store'])->name('household.store');
    Route::get('dashboard/households/{household}', [HouseholdController::class, 'show'])->name('household.show');
    Route::patch('dashboard/households/{household}', [HouseholdController::class, 'update'])->name('household.update');
    Route::post('dashboard/households/{household}/fast-id', [HouseholdController::class, 'generateFastId'])->name('household.fast-id.generate');
    Route::patch('dashboard/households/{household}/verification', [HouseholdController::class, 'verify'])->name('household.verify');
    Route::post('dashboard/fast-id/lookup', [HouseholdController::class, 'lookupFastId'])->name('fast-id.lookup');
    Route::get('dashboard/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('dashboard/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('dashboard/audit', [AuditController::class, 'index'])->name('audit.index');

    Route::get('dashboard/interventions', [InterventionController::class, 'index'])->name('intervention.index');
    Route::post('dashboard/interventions', [InterventionController::class, 'store'])->name('intervention.store');
    Route::patch('dashboard/interventions/{intervention}', [InterventionController::class, 'update'])->name('intervention.update');
});

require __DIR__.'/settings.php';