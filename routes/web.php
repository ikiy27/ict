<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserControlController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NavigationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\SuratPermohonanController;
use App\Http\Controllers\PermohonanProjekController;
use App\Http\Controllers\KelulusanController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;


// Routes available before login
Route::get('/', function () {
    return view('auth.login');
});

// Authentication Routes 
Auth::routes();

// Route::post('/login', [LoginController::class, 'login'])->name('login');
// Route::get('/logout', [LoginController::class, 'logout'])->name('logout1');

// Route groups for authenticated users with dynamic database middleware
Route::middleware(['auth'])->group(function () {

    // Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('dbConnCheck');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route::get('/register', [RegisterController::class, 'register'])->name('register');
    Route::resource('suratPermohonan', SuratPermohonanController::class);
    Route::resource('permohonanProjek', PermohonanProjekController::class);
    Route::get('/milestone/{id}', [PermohonanProjekController::class, 'showMilestone'])->name('milestone.show');
    Route::post('/milestone/{id}', [PermohonanProjekController::class, 'storeMilestone'])->name('milestone.store');
    // Route::put('/milestone/{id}', [PermohonanProjekController::class, 'updateMilestone'])->name('milestone.update');
    Route::delete('/milestone/{id}', [PermohonanProjekController::class, 'destroyMilestone'])->name('milestone.destroy');

    Route::resource('kelulusan', KelulusanController::class);
    Route::put('/kelulusan/{id}/update-status', [KelulusanController::class, 'updateStatus'])->name('kelulusan.updateStatus');

    Route::group(['prefix' => 'report', 'as' => 'report.'], function () {
        Route::get('/index', [ReportController::class, 'index'])->name('index');
        Route::post('/laporan', [ReportController::class, 'laporan'])->name('laporan');
    });

    Route::group(['prefix' => 'user', 'as' => 'user.'], function () {
        Route::get('/index', [UserController::class, 'index'])->name('index');
        Route::get('create', [UserController::class, 'create'])->name('create');
        Route::post('store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
    });

    Route::group(['prefix' => 'auditLog', 'as' => 'auditLog.'], function () {
        Route::get('/index', [AuditLogController::class, 'index'])->name('index');
        Route::get('/show/{id}', [AuditLogController::class, 'show'])->name('show');
        // Route::get('/edit/{id}', [AuditLogController::class, 'edit'])->name('edit');
        // Route::put('/update/{id}', [AuditLogController::class, 'update'])->name('update');
    });

    Route::resource('role', RoleController::class);
    Route::resource('permission', PermissionController::class);

    // Extra for assigning permissions to role
    Route::get('role/{id}/permissions', [RoleController::class, 'editPermissions'])->name('role.editPermissions');
    Route::put('role/{id}/permissions', [RoleController::class, 'updatePermissions'])->name('role.updatePermissions');

    Route::post('/surat-permohonan/{id}/progress', [SuratPermohonanController::class, 'storeProgress'])->name('progress.store');

});

