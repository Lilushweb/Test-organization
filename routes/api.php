<?php

use App\Http\Controllers\Organization\OrganizationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/organization')->group(function () {
    Route::get('/by-building', [OrganizationController::class, 'getOrganizationByBuild']);
    Route::get('/by-activity', [OrganizationController::class, 'getOrganizationByActivity']);
    Route::get('/by-id', [OrganizationController::class, 'getOrganizationById']);
    Route::get('/by-name', [OrganizationController::class, 'getOrganizationByName']);
    Route::get('/by-activity-name', [OrganizationController::class, 'getByActivity']);
    Route::get('/in-radius', [OrganizationController::class, 'getOrganizationsInRadius']);
});
