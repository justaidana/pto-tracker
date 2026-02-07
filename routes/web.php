<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\EmploymentTypeController;
use App\Http\Controllers\Admin\PtoTypeController;
use App\Http\Controllers\Admin\PtoAllowanceController;
use App\Http\Controllers\Superadmin\DashboardController as SuperadminDashboardController;
use App\Http\Controllers\Superadmin\OrganizationController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\ManagerSelectionController;
use App\Http\Controllers\Staff\PtoRequestController;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Manager\SuperviseeController;
use App\Http\Controllers\Manager\PtoApprovalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== Guest Routes ====================
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect()->route('login'));

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/invitation/{token}', [AuthController::class, 'showAcceptInvitation'])->name('invitation.accept');
    Route::post('/invitation/{token}', [AuthController::class, 'acceptInvitation']);
});

// ==================== Authenticated Routes ====================
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ==================== Superadmin Routes ====================
    Route::middleware('role:superadmin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/dashboard', [SuperadminDashboardController::class, 'index'])->name('dashboard');
        
        // Organization management
        Route::resource('organizations', OrganizationController::class);
        
        // Organization switching
        Route::post('/switch-organization/{organization}', [SuperadminDashboardController::class, 'switchOrganization'])->name('switch-organization');
        Route::post('/exit-organization-view', [SuperadminDashboardController::class, 'exitOrganizationView'])->name('exit-organization-view');
    });

    // ==================== Admin Routes ====================
    Route::middleware('role:admin,superadmin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Users
        Route::resource('users', UserController::class);
        Route::post('/users/{user}/resend-invitation', [UserController::class, 'resendInvitation'])->name('users.resend-invitation');

        // Employment Types
        Route::resource('employment-types', EmploymentTypeController::class);

        // PTO Types
        Route::resource('pto-types', PtoTypeController::class);

        // PTO Allowances
        Route::resource('pto-allowances', PtoAllowanceController::class);
    });

    // ==================== Manager Routes ====================
    Route::middleware('role:manager')->prefix('manager')->name('manager.')->group(function () {
        Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');

        // Supervisees
        Route::get('/supervisees', [SuperviseeController::class, 'index'])->name('supervisees.index');
        Route::get('/supervisees/{supervisee}', [SuperviseeController::class, 'show'])->name('supervisees.show');
        Route::get('/supervisees/{supervisee}/pto-history', [SuperviseeController::class, 'ptoHistory'])->name('supervisees.pto-history');

        // Approvals
        Route::get('/approvals', [PtoApprovalController::class, 'index'])->name('approvals.index');
        Route::get('/approvals/{ptoRequest}', [PtoApprovalController::class, 'show'])->name('approvals.show');
        Route::post('/approvals/{ptoRequest}/approve', [PtoApprovalController::class, 'approve'])->name('approvals.approve');
        Route::get('/approvals/{ptoRequest}/reject', [PtoApprovalController::class, 'rejectForm'])->name('approvals.reject-form');
        Route::post('/approvals/{ptoRequest}/reject', [PtoApprovalController::class, 'reject'])->name('approvals.reject');

        // Manager's own PTO (uses staff routes)
        Route::get('/my-pto', [PtoRequestController::class, 'index'])->name('my-pto.index');
        Route::get('/my-pto/create', [PtoRequestController::class, 'create'])->name('my-pto.create');
        Route::post('/my-pto', [PtoRequestController::class, 'store'])->name('my-pto.store');
        Route::get('/my-pto/{ptoRequest}', [PtoRequestController::class, 'show'])->name('my-pto.show');
    });

    // ==================== Staff Routes ====================
    Route::middleware('role:staff,manager')->prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');

        // Manager Selection
        Route::get('/manager-selection', [ManagerSelectionController::class, 'index'])->name('manager-selection');
        Route::post('/manager-selection', [ManagerSelectionController::class, 'store'])->name('manager-selection.store');

        // PTO Requests
        Route::get('/pto-requests', [PtoRequestController::class, 'index'])->name('pto-requests.index');
        Route::get('/pto-requests/create', [PtoRequestController::class, 'create'])->name('pto-requests.create');
        Route::post('/pto-requests', [PtoRequestController::class, 'store'])->name('pto-requests.store');
        Route::get('/pto-requests/{ptoRequest}', [PtoRequestController::class, 'show'])->name('pto-requests.show');
        Route::post('/pto-requests/{ptoRequest}/cancel', [PtoRequestController::class, 'cancel'])->name('pto-requests.cancel');
        Route::post('/pto-requests/{ptoRequest}/mark-as-taken', [PtoRequestController::class, 'markAsTaken'])->name('pto-requests.mark-as-taken');
    });
});
