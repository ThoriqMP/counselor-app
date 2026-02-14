<?php

use App\Http\Controllers\Admin\InstrumentController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\UserController; // Import Admin User Controller
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    // Redirect based on role (optional, but good for UX)
    // if ($user->role === 'admin') return redirect()->route('admin.users.index');

    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Custom Auth (no Breeze)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('verify-email', \App\Http\Controllers\Auth\EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', \App\Http\Controllers\Auth\VerifyEmailController::class)->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('email/verification-notification', [\App\Http\Controllers\Auth\EmailVerificationNotificationController::class, 'store'])->name('verification.send');
    Route::get('confirm-password', [\App\Http\Controllers\Auth\ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [\App\Http\Controllers\Auth\ConfirmablePasswordController::class, 'store']);
    Route::put('password', [\App\Http\Controllers\Auth\PasswordController::class, 'update'])->name('password.update');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // User Management Routes
    Route::resource('users', UserController::class);
    Route::resource('questions', QuestionController::class);
    Route::resource('instruments', InstrumentController::class);
    Route::get('instruments/{instrument}/preview', [InstrumentController::class, 'preview'])->name('instruments.preview');
    
    // Admin Payroll Routes
    Route::get('/payroll', [\App\Http\Controllers\Admin\PayrollController::class, 'index'])->name('payroll.index');
    Route::post('/payroll/{id}/confirm', [\App\Http\Controllers\Admin\PayrollController::class, 'confirm'])->name('payroll.confirm');
    Route::post('/payroll/{id}/reject', [\App\Http\Controllers\Admin\PayrollController::class, 'reject'])->name('payroll.reject');
});

// Psychologist Routes (Placeholder)
Route::middleware(['auth', 'role:psychologist'])->prefix('psychologist')->name('psychologist.')->group(function () {
    Route::get('/assessments', [\App\Http\Controllers\Psychologist\AssessmentController::class, 'index'])->name('assessments.index');
    Route::get('/assessments/{ticket}', [\App\Http\Controllers\Psychologist\AssessmentController::class, 'show'])->name('assessments.show');
    Route::post('/assessments/{ticket}/points', [\App\Http\Controllers\Psychologist\AssessmentController::class, 'storePoint'])->name('assessments.points.store');
    Route::get('/schedules', [\App\Http\Controllers\Psychologist\ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/schedules/create', [\App\Http\Controllers\Psychologist\ScheduleController::class, 'create'])->name('schedules.create');
    Route::post('/schedules', [\App\Http\Controllers\Psychologist\ScheduleController::class, 'store'])->name('schedules.store');
    
    // Referrals (Operan)
    Route::get('/referrals', [\App\Http\Controllers\Psychologist\ReferralController::class, 'index'])->name('referrals.index');
    Route::get('/referrals/{booking}', [\App\Http\Controllers\Psychologist\ReferralController::class, 'show'])->name('referrals.show');
    Route::put('/referrals/{booking}', [\App\Http\Controllers\Psychologist\ReferralController::class, 'update'])->name('referrals.update');
});

// Counselor Routes (Placeholder)
Route::middleware(['auth', 'role:counselor'])->prefix('counselor')->name('counselor.')->group(function () {
    Route::get('/tickets', [\App\Http\Controllers\Counselor\TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [\App\Http\Controllers\Counselor\TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [\App\Http\Controllers\Counselor\TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [\App\Http\Controllers\Counselor\TicketController::class, 'show'])->name('tickets.show');
    Route::get('/tickets/{ticket}/instrument', [\App\Http\Controllers\Counselor\TicketController::class, 'instrument'])->name('tickets.instrument');
    Route::post('/tickets/{ticket}/instrument', [\App\Http\Controllers\Counselor\TicketController::class, 'finalize'])->name('tickets.finalize');
    Route::get('/checklist', [\App\Http\Controllers\Counselor\CounselingController::class, 'index'])->name('checklist.index');
    Route::get('/checklist/{ticketId}', [\App\Http\Controllers\Counselor\CounselingController::class, 'show'])->name('checklist.show');
    Route::get('/checklist/{ticketId}/report', [\App\Http\Controllers\Counselor\CounselingController::class, 'showReport'])->name('checklist.report');
    Route::get('/checklist/{ticketId}/pdf', [\App\Http\Controllers\Counselor\CounselingController::class, 'downloadPdf'])->name('checklist.pdf');
    Route::post('/checklist/toggle/{point}', [\App\Http\Controllers\Counselor\CounselingController::class, 'toggle'])->name('checklist.toggle');
    Route::get('/escalations/create/{registrationId}', [\App\Http\Controllers\Counselor\EscalationController::class, 'create'])->name('escalations.create');
    Route::post('/escalations/{registrationId}', [\App\Http\Controllers\Counselor\EscalationController::class, 'store'])->name('escalations.store');
    Route::get('/escalations/ticket/{ticket}/create', [\App\Http\Controllers\Counselor\EscalationController::class, 'createTicket'])->name('escalations.ticket.create');
    Route::post('/escalations/ticket/{ticket}', [\App\Http\Controllers\Counselor\EscalationController::class, 'storeTicket'])->name('escalations.ticket.store');
    Route::get('/escalations/available-slots', [\App\Http\Controllers\Counselor\EscalationController::class, 'availableSlots'])->name('escalations.available-slots');
    
    // New Booking System Routes
    Route::get('/psychologists/{id}/available-dates', [\App\Http\Controllers\Api\PsychologistController::class, 'availableDates'])->name('psychologists.available-dates');
    Route::get('/psychologists/{id}/available-slots', [\App\Http\Controllers\Api\PsychologistController::class, 'availableSlots'])->name('psychologists.available-slots');
    Route::post('/counseling/operate', [\App\Http\Controllers\Api\BookingController::class, 'operate'])->name('booking.operate');

    Route::get('/payroll', [\App\Http\Controllers\Counselor\PayrollController::class, 'index'])->name('payroll.index');
    Route::post('/payroll/request', [\App\Http\Controllers\Counselor\PayrollController::class, 'requestTransfer'])->name('payroll.request');
});

Route::prefix('t')->name('ticket.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Ticket\AccessController::class, 'enterCode'])->name('enter');
    Route::post('/', [\App\Http\Controllers\Ticket\AccessController::class, 'submitCode'])->name('submit');
    Route::get('/{token}', [\App\Http\Controllers\Ticket\AssessmentController::class, 'onboard'])->name('onboard');
    Route::post('/{token}/start', [\App\Http\Controllers\Ticket\AssessmentController::class, 'start'])->middleware('throttle:ticket-start')->name('start');
    Route::get('/{token}/step/{step}', [\App\Http\Controllers\Ticket\AssessmentController::class, 'step'])->middleware('ticket.started')->name('step');
    Route::post('/{token}/answer', [\App\Http\Controllers\Ticket\AssessmentController::class, 'saveAnswer'])->middleware('ticket.started')->name('answer');
    Route::post('/{token}/finish', [\App\Http\Controllers\Ticket\AssessmentController::class, 'finish'])->middleware('ticket.started')->name('finish');
    Route::get('/{token}/done', [\App\Http\Controllers\Ticket\AssessmentController::class, 'done'])->name('done');
});

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/assessments', [\App\Http\Controllers\User\AssessmentController::class, 'index'])->name('assessments.index');
    Route::get('/assessments/{registration}', [\App\Http\Controllers\User\AssessmentController::class, 'show'])->name('assessments.show');
    Route::get('/assessments/{registration}/start', [\App\Http\Controllers\User\AssessmentController::class, 'start'])->name('assessments.start');
    Route::get('/assessments/{registration}/step/{step}', [\App\Http\Controllers\User\AssessmentController::class, 'step'])->name('assessments.step');
    Route::post('/assessments/{registration}/answer', [\App\Http\Controllers\User\AssessmentController::class, 'saveAnswer'])->name('assessments.answer');
    Route::post('/assessments/{registration}/finish', [\App\Http\Controllers\User\AssessmentController::class, 'finish'])->name('assessments.finish');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Removed Breeze auth routes
