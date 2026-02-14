<?php

use App\Http\Controllers\Api\CounselingPointController as ApiCounselingPointController;
use App\Http\Controllers\Api\GuestAssessmentController as ApiGuestAssessmentController;
use App\Http\Controllers\Api\PayrollReportController as ApiPayrollReportController;
use App\Http\Controllers\Api\PsychologistMonitoringController as ApiPsychologistMonitoringController;
use App\Http\Controllers\Api\TicketController as ApiTicketController;
use App\Http\Controllers\Api\V1\Admin\UserController;
use App\Http\Controllers\Api\V1\AssessmentController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CounselingController;
use App\Http\Controllers\Api\V1\EscalationController;
use App\Http\Controllers\Api\V1\PayrollController;
use App\Http\Controllers\Api\PsychologistController;
use App\Http\Controllers\Api\BookingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/tickets/generate', [ApiTicketController::class, 'generate'])
    ->middleware(['auth:sanctum', 'role:counselor']);

Route::get('/assessment/start/{access_code}', [ApiGuestAssessmentController::class, 'start'])
    ->middleware(['throttle:ticket-code']);

Route::post('/assessment/submit', [ApiGuestAssessmentController::class, 'submit'])
    ->middleware(['throttle:ticket-submit']);

Route::get('/assessment/result/{access_code}', [ApiGuestAssessmentController::class, 'result'])
    ->middleware(['throttle:ticket-code']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/psychologist/monitoring', [ApiPsychologistMonitoringController::class, 'index'])
        ->middleware('role:psychologist');

    Route::patch('/counseling-points/{id}', [ApiCounselingPointController::class, 'update'])
        ->middleware('role:counselor,psychologist');

    Route::get('/payroll/monthly-report', [ApiPayrollReportController::class, 'monthlyReport'])
        ->middleware('role:admin,counselor');
});

Route::prefix('v1')->group(function () {
    // Auth Routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        // Admin Routes
        Route::prefix('admin')->middleware('role:admin')->group(function () {
            Route::apiResource('users', UserController::class);
            Route::apiResource('questions', AssessmentController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::apiResource('instruments', AssessmentController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::get('/payroll/reports', [PayrollController::class, 'reports']);
            Route::put('/payroll/{id}/mark-paid', [PayrollController::class, 'markPaid']);
        });

        // Psychologist Routes
        Route::prefix('psychologist')->middleware('role:psychologist')->group(function () {
            Route::get('/assessments', [AssessmentController::class, 'index']); // Review results
            Route::post('/counseling-points', [CounselingController::class, 'storePoint']);
            Route::apiResource('schedules', EscalationController::class);
        });

        // Counselor Routes
        Route::prefix('counselor')->middleware('role:counselor')->group(function () {
            Route::post('/registrations', [AssessmentController::class, 'registerUser']);
            Route::get('/checklist/{registration_id}', [CounselingController::class, 'checklist']);
            Route::put('/checklist/{point_id}/check', [CounselingController::class, 'checkPoint']);
            Route::post('/escalations', [EscalationController::class, 'store']);
            Route::get('/payroll/my-reports', [PayrollController::class, 'myReports']);
        });

        // User Routes
        Route::prefix('user')->middleware('role:user')->group(function () {
            Route::get('/assessments', [AssessmentController::class, 'userAssessments']);
            Route::post('/assessments/submit', [AssessmentController::class, 'submit']);
        });

        // Shared/Common Routes
        Route::get('/assessments/{id}', [AssessmentController::class, 'show']);
    });
});
