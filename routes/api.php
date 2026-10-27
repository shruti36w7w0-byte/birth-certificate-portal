
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\BirthCertificateApplicationController;
use App\Http\Controllers\Api\AdminController;

// Public authentication routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Public location routes
Route::get('/states', [LocationController::class, 'states']);

Route::get('/states/{stateId}/districts', [
    LocationController::class,
    'districts'
]);

// Authenticated routes
Route::middleware('auth:api')->group(function () {

    // Authentication routes
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Location management routes
    Route::post('/states', [LocationController::class, 'storeStates']);
    Route::post('/districts', [LocationController::class, 'storeDistricts']);

    // Citizen application routes
    Route::get('/applications', [
        BirthCertificateApplicationController::class,
        'index'
    ]);

    Route::post('/applications', [
        BirthCertificateApplicationController::class,
        'store'
    ]);

    Route::get('/applications/{id}', [
        BirthCertificateApplicationController::class,
        'show'
    ]);

    // Citizen: Download approved birth certificate PDF
    Route::get('/applications/{id}/certificate', [
        BirthCertificateApplicationController::class,
        'downloadCertificate'
    ]);

    // Citizen: Resubmit rejected application
    Route::put('/applications/{id}/resubmit', [
        BirthCertificateApplicationController::class,
        'resubmit'
    ]);

    // Clerk application routes
    Route::middleware('role:ROLE_CLERK,ROLE_ADMIN')
        ->prefix('clerk')
        ->group(function () {

            Route::get('/applications', [
                BirthCertificateApplicationController::class,
                'clerkIndex'
            ]);

            Route::post('/applications/{id}/approve', [
                BirthCertificateApplicationController::class,
                'approve'
            ]);

            Route::post('/applications/{id}/reject', [
                BirthCertificateApplicationController::class,
                'reject'
            ]);
        });

    // Admin-only routes
    Route::middleware('role:ROLE_ADMIN')
        ->prefix('admin')
        ->group(function () {

            Route::post('/clerks', [
                AdminController::class,
                'createClerk'
            ]);
        });
});
