<?php

declare(strict_types=1);

use App\Http\Controllers\AccountJobController;
use App\Http\Controllers\AccountRequestController;
use App\Http\Controllers\AuditTrailRequestController;
use App\Http\Controllers\GeneralNotificationController;
use App\Http\Controllers\InspectionRequestController;
use App\Http\Controllers\OrganisationController;
use App\Http\Controllers\RegistrantController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserNotificationController;
use App\Http\Controllers\VaccinationController;
use App\Http\Controllers\VaccineBatchController;
use App\Http\Controllers\ZkviController;
use Illuminate\Support\Facades\Route;

Route::middleware('cn:zeiko')->group(function () {
    Route::get('/user/account_jobs', [UserController::class, 'getRandomAccountJob']);
    Route::post('/user/account_jobs', [UserController::class, 'resolveAccountJob']);

    Route::get('/account_requests/random', [AccountRequestController::class, 'random']);
    Route::get('/account_requests/entry/{id}', [AccountRequestController::class, 'accountRequest']);
    Route::post('/account_requests/entry/{id}/mark', [AccountRequestController::class, 'markRead']);
    Route::get('/account_requests/count/unsynchronised', [AccountRequestController::class, 'unSynchronisedCount']);

    Route::post('/notifications', [UserNotificationController::class, 'create']);

    Route::get('/audit-trails/random', [AuditTrailRequestController::class, 'random']);
    Route::post('/audit-trails', [AuditTrailRequestController::class, 'update']);

    Route::get('/dossiers/entry/{id}', [ZkviController::class, 'retrieve']);
    Route::post('/dossiers/entry/{id}/mark', [ZkviController::class, 'markRead']);

    Route::get('/registrants/random', [RegistrantController::class, 'random']);
    Route::post('/registrants/entry/{id}/mark', [RegistrantController::class, 'markRead']);

    Route::get('/inspection-requests/random', [InspectionRequestController::class, 'random']);
    Route::post('/inspection-requests', [InspectionRequestController::class, 'update']);

    Route::get('/vaccinations/random', [VaccinationController::class, 'random']);
    Route::get('/vaccinations/entry/{id}', [VaccinationController::class, 'vaccination']);
    Route::post('/vaccinations/entry/{id}/mark', [VaccinationController::class, 'markRead']);
    Route::get('/vaccinations/count/unsynchronised', [VaccinationController::class, 'unSynchronisedCount']);

    // There routes are not used probably. Create a deprecation warning so we can remove them later
    Route::middleware('deprecated')->group(function () {
        Route::get(
            '/audit-trails/count/unsynchronised',
            [AuditTrailRequestController::class, 'unSynchronisedCount']
        );
        Route::get('/audit-trails/count/synchronised', [AuditTrailRequestController::class, 'synchronisedCount']);
        Route::get('/account_requests/count/synchronised', [AccountRequestController::class, 'synchronisedCount']);
        Route::get('/dossiers/count/unsynchronised', [ZkviController::class, 'unsynchronisedCount']);
        Route::get('/dossiers/count/synchronised', [ZkviController::class, 'synchronisedCount']);
        Route::get('/dossiers/list/unsynchronised', [ZkviController::class, 'unSynchronisedList']);
        Route::get('/dossiers/bsn/{bsn}', [ZkviController::class, 'listByBsn']);
        Route::post('/user/2fa-reset', [UserController::class, 'mfareset']);
        Route::get(
            '/inspection-requests/count/unsynchronised',
            [InspectionRequestController::class, 'unSynchronisedCount']
        );
        Route::get(
            '/inspection-requests/count/synchronised',
            [InspectionRequestController::class, 'synchronisedCount']
        );
        Route::get('/vaccinations/unsynchronised', [VaccinationController::class, 'unSynchronised']);
        Route::get('/vaccinations/synchronised', [VaccinationController::class, 'synchronised']);
        Route::get('/vaccinations/count/synchronised', [VaccinationController::class, 'synchronisedCount']);
    });
});

Route::middleware('cn:viep')->group(function () {
    Route::get('/user/{email}', [UserController::class, 'fetch']);
    Route::post('/user/{email}', [UserController::class, 'update']);

    Route::get('/organisations', [OrganisationController::class, 'list']);

    Route::get('/vaccine-batches', [VaccineBatchController::class, 'list']);

    Route::get('/account_jobs', [AccountJobController::class, 'list']);
    Route::get('/account_jobs/history', [AccountJobController::class, 'listHistory']);
    Route::post('/account_jobs/entry/{id}/accept', [AccountJobController::class, 'accept']);
    Route::post('/account_jobs/entry/{id}/reject', [AccountJobController::class, 'reject']);
    Route::get('/account_jobs/entry/{id}', [AccountJobController::class, 'entry']);
    Route::delete('/account_jobs/entry/{id}', [AccountJobController::class, 'delete']);

    Route::get('/account_requests', [AccountRequestController::class, 'list']);
});

Route::middleware('cn:zeiko,viep')->group(function () {
    Route::post('/user', [UserController::class, 'create']);
    Route::post('/user/{email}/activate', [UserController::class, 'activate']);
    Route::post('/user/{email}/deactivate', [UserController::class, 'deactivate']);
    Route::post('/user/{email}/reset', [UserController::class, 'reset']);

    Route::get('/users', [UserController::class, 'list']);

    Route::post('/vaccine-batches', [VaccineBatchController::class, 'add']);

    Route::post('/organisation', [OrganisationController::class, 'create']);
    Route::post('/organisation/entry/{id}', [OrganisationController::class, 'update']);

    Route::post('/general-notification', [GeneralNotificationController::class, 'create']);
    Route::post('/general-notification/{id}', [GeneralNotificationController::class, 'update']);
    Route::delete('/general-notification/{id}', [GeneralNotificationController::class, 'delete']);
});
