<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SuccessStoryController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminPengaduanController; 
use App\Http\Controllers\Admin\AdminInstitutionController;
use App\Http\Controllers\Admin\AdminSuccessStoryController;

// Home (public)
Route::get('/', [HomeController::class, 'welcome'])->name('home');

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Public Success Stories
Route::get('/success-stories', [SuccessStoryController::class, 'index'])->name('success-stories.index');
Route::get('/success-stories/{successStory}', [SuccessStoryController::class, 'show'])->name('success-stories.show');

// Test Route (temporary)
Route::get('/test-create', [SuccessStoryController::class, 'create'])->name('test.create');

// Protected Routes (untuk semua user yang login)
Route::middleware(['auth'])->group(function () {
    // User Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Success Stories (user)
    Route::get('/success-stories/create', [SuccessStoryController::class, 'create'])->name('success-stories.create');
    Route::post('/success-stories', [SuccessStoryController::class, 'store'])->name('success-stories.store');

    // Pengaduan (CRUD untuk user)
    Route::resource('pengaduan', PengaduanController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile/delete', [ProfileController::class, 'userDeleteUser'])->name('profile.delete');
});

// Admin Routes (hanya untuk role admin)
Route::middleware(['auth', 'IsAdmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // ===== Dashboard =====
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // ===== Users Management =====
        Route::get('/users', [AdminDashboardController::class, 'usersIndex'])
            ->name('users.index');
        Route::patch('/users/{user}/toggle-active', [AdminDashboardController::class, 'userToggleActive'])
            ->name('users.toggle-active');
        Route::post('/users/{user}/verify', [AdminDashboardController::class, 'verifyUserEmail'])
            ->name('users.verify');
        Route::delete('/users/{user}', [AdminDashboardController::class, 'deleteUser'])
            ->name('users.delete');

        // ===== Pengaduan Management =====
        Route::resource('pengaduan', AdminPengaduanController::class);
        Route::patch('/pengaduan/{pengaduan}/status', [AdminPengaduanController::class, 'updateStatus'])
            ->name('pengaduan.updateStatus');
        Route::post('/pengaduan/{pengaduan}/respond', [AdminPengaduanController::class, 'respond'])
            ->name('pengaduan.respond');
        Route::patch('/pengaduan/{pengaduan}/mark-complete', [AdminPengaduanController::class, 'markComplete'])
            ->name('pengaduan.markComplete');

        // ===== Success Stories Management =====
        Route::resource('success-stories', AdminSuccessStoryController::class);
        Route::patch('/success-stories/{successStory}/toggle-active', [AdminSuccessStoryController::class, 'toggleActive'])
            ->name('success-stories.toggle-active');

        // ===== Institutions Management =====
        Route::resource('institutions', AdminInstitutionController::class);
        Route::patch('/institutions/{institution}/toggle-active', [AdminInstitutionController::class, 'toggleActive'])
            ->name('institutions.toggle-active');
        
        // Routes untuk mengelola akun admin institusi
        Route::post('/institutions/{institution}/create-admin', [AdminInstitutionController::class, 'createAdminAccount'])
            ->name('institutions.create-admin');
        Route::post('/institutions/{institution}/reset-admin-password', [AdminInstitutionController::class, 'resetAdminPassword'])
            ->name('institutions.reset-admin-password');
        Route::delete('/institutions/{institution}/delete-admin-account', [AdminInstitutionController::class, 'deleteAdminAccount'])
            ->name('institutions.delete-admin-account');

        // ===== Reports =====
        Route::get('/reports', [AdminDashboardController::class, 'reports'])
            ->name('reports');
        Route::post('/reports/export-pdf', [AdminDashboardController::class, 'exportPDF'])
            ->name('reports.export-pdf');
        Route::post('/reports/export-excel', [AdminDashboardController::class, 'exportExcel'])
            ->name('reports.export-excel');
        
        // ===== Settings ===== (jika ada)
        // Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
        // Route::post('/settings', [AdminDashboardController::class, 'settingsUpdate'])->name('settings.update');
    });

// Public Pages
Route::view('/about', 'about')->name('about');
Route::view('/help', 'help')->name('help');

// Hapus route yang duplicate (pastikan hanya satu route untuk setiap endpoint)
// Route::get('/institutions', [AdminDashboardController::class, 'institutionsIndex']) // HAPUS INI
//     ->name('institutions.index');

// Institution Routes
Route::middleware(['auth', 'institution']) // Gunakan kedua middleware
    ->prefix('institution')
    ->name('institution.')
    ->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [App\Http\Controllers\Institution\DashboardController::class, 'index'])
            ->name('dashboard');
        
        // Pengaduan Management
        Route::get('/pengaduan', [App\Http\Controllers\Institution\DashboardController::class, 'pengaduanIndex'])
            ->name('pengaduan.index');
        
        Route::get('/pengaduan/{id}', [App\Http\Controllers\Institution\DashboardController::class, 'pengaduanShow'])
            ->name('pengaduan.show');
        
        Route::post('/pengaduan/{id}/status', [App\Http\Controllers\Institution\DashboardController::class, 'updateStatus'])
            ->name('pengaduan.update-status');
        
        // Export
        Route::get('/export', [App\Http\Controllers\Institution\DashboardController::class, 'export'])
            ->name('export');
        
        // Profile
        Route::get('/profile', [App\Http\Controllers\Institution\DashboardController::class, 'profile'])
            ->name('profile');
        
        Route::post('/profile', [App\Http\Controllers\Institution\DashboardController::class, 'updateProfile'])
            ->name('profile.update');

         Route::prefix('account')->name('account.')->group(function () {
            Route::get('/settings', [App\Http\Controllers\Institution\AccountController::class, 'settings'])
                ->name('settings');
            Route::put('/update', [App\Http\Controllers\Institution\AccountController::class, 'updateAccount'])
                ->name('update');
            Route::put('/institution', [App\Http\Controllers\Institution\AccountController::class, 'updateInstitution'])
                ->name('update.institution');
            Route::get('/security', [App\Http\Controllers\Institution\AccountController::class, 'security'])
                ->name('security');
            Route::put('/security', [App\Http\Controllers\Institution\AccountController::class, 'updateSecurity'])
                ->name('update.security');
        });
    });