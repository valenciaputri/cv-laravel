<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ContactController;

// ROUTE PORTFOLIO
Route::get('/', [PortfolioController::class, 'index']);

// ROUTE CONTACT
Route::post('/contact', [PortfolioController::class, 'storeContact'])
    ->name('contact.store');

// ROUTE ADMIN LOGIN
Route::get('/admin/login', [AdminController::class, 'login'])
    ->name('admin.login');

Route::post('/admin/login', [AdminController::class, 'authenticate'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AdminController::class, 'logout'])
    ->name('admin.logout');

// ROUTE ADMIN DASHBOARD
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');

// ROUTE KELOLA SKILL
Route::get('/admin/skills', [SkillController::class, 'index'])
    ->name('admin.skills.index');

Route::get('/admin/skills/create', [SkillController::class, 'create'])
    ->name('admin.skills.create');

Route::post('/admin/skills', [SkillController::class, 'store'])
    ->name('admin.skills.store');

Route::get('/admin/skills/{id}/edit', [SkillController::class, 'edit'])
    ->name('admin.skills.edit');

Route::put('/admin/skills/{id}', [SkillController::class, 'update'])
    ->name('admin.skills.update');

Route::delete('/admin/skills/{id}', [SkillController::class, 'destroy'])
    ->name('admin.skills.destroy');

// ROUTE PESAN KONTAK
Route::get('/admin/contacts', [ContactController::class, 'index'])
    ->name('admin.contacts.index');

Route::delete('/admin/contacts/{id}', [ContactController::class, 'destroy'])
    ->name('admin.contacts.destroy');