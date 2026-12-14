<?php

use App\Http\Controllers\AlternativeController;
use App\Http\Controllers\CalculationController;
use App\Http\Controllers\CriterionController;
use App\Http\Controllers\DssDashboardController;
use App\Http\Controllers\MigrationToolsController;
use Illuminate\Support\Facades\Route;

// Analisis & Simulasi
Route::get('/', [DssDashboardController::class, 'index'])->name('dss.dashboard');
Route::get('/calculations', [CalculationController::class, 'index'])->name('dss.calculations.index');
Route::get('/calculations/export-csv', [CalculationController::class, 'exportCsv'])->name('dss.calculations.csv');

// Kelola Data Master: Studi Kasus
Route::get('/studies', [DssDashboardController::class, 'studies'])->name('dss.studies.index');
Route::post('/studies', [DssDashboardController::class, 'storeStudy'])->name('dss.studies.store');
Route::put('/studies/{study}', [DssDashboardController::class, 'updateStudy'])->name('dss.studies.update');
Route::post('/studies/{study}/activate', [DssDashboardController::class, 'activateStudy'])->name('dss.studies.activate');
Route::delete('/studies/{study}', [DssDashboardController::class, 'destroyStudy'])->name('dss.studies.destroy');

// Kelola Data Master: Kriteria & Bobot + Rubrik Skoring (CRUD)
Route::get('/criteria', [CriterionController::class, 'index'])->name('dss.criteria.index');
Route::post('/criteria', [CriterionController::class, 'store'])->name('dss.criteria.store');
Route::post('/criteria/weights', [CriterionController::class, 'updateQuickWeights'])->name('dss.criteria.weights');
Route::post('/criteria/normalize', [CriterionController::class, 'normalizeWeights'])->name('dss.criteria.normalize');
Route::get('/criteria/{criterion}/edit', [CriterionController::class, 'edit'])->name('dss.criteria.edit');
Route::put('/criteria/{criterion}', [CriterionController::class, 'update'])->name('dss.criteria.update');
Route::delete('/criteria/{criterion}', [CriterionController::class, 'destroy'])->name('dss.criteria.destroy');

// Kelola Data Master: Data Alternatif & Penilaian (CRUD)
Route::get('/alternatives', [AlternativeController::class, 'index'])->name('dss.alternatives.index');
Route::get('/alternatives/create', [AlternativeController::class, 'create'])->name('dss.alternatives.create');
Route::post('/alternatives', [AlternativeController::class, 'store'])->name('dss.alternatives.store');
Route::get('/alternatives/{alternative}/edit', [AlternativeController::class, 'edit'])->name('dss.alternatives.edit');
Route::put('/alternatives/{alternative}', [AlternativeController::class, 'update'])->name('dss.alternatives.update');
Route::delete('/alternatives/{alternative}', [AlternativeController::class, 'destroy'])->name('dss.alternatives.destroy');

// Referensi & Cadangan Data
Route::get('/guide', [DssDashboardController::class, 'guide'])->name('dss.guide');
Route::get('/backup', [MigrationToolsController::class, 'index'])->name('dss.migration.index');
Route::redirect('/migration', '/backup');
Route::get('/backup/export-json', [MigrationToolsController::class, 'exportJson'])->name('dss.migration.export-json');
Route::post('/backup/import-json', [MigrationToolsController::class, 'importJson'])->name('dss.migration.import-json');
Route::get('/backup/export-sql', [MigrationToolsController::class, 'exportSql'])->name('dss.migration.export-sql');
Route::post('/backup/reseed', [MigrationToolsController::class, 'reseedExcel'])->name('dss.migration.reseed');
