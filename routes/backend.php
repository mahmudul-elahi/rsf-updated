<?php

use App\Enums\UserRole;
use App\Http\Controllers\Backend\AccessibilityController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\ClientController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\EmailController;
use App\Http\Controllers\Backend\HomepageController;
use App\Http\Controllers\Backend\MenuController;
use App\Http\Controllers\Backend\PageController;
use App\Http\Controllers\Backend\PasskeyController;
use App\Http\Controllers\Backend\ProductCategoryController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\ProjectController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\TeamMemberController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware(['role:'.UserRole::ADMIN->value, 'auth'])->group(function (): void {
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('profile', [ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('profile/info', [ProfileController::class, 'updateProfile'])->name('admin.profile.info');
    Route::put('profile/email', [ProfileController::class, 'updateEmail'])->name('admin.profile.email');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('admin.profile.password');
    Route::post('profile/passkeys/options', [PasskeyController::class, 'options'])->middleware('throttle:20,1')->name('admin.passkeys.options');
    Route::post('profile/passkeys', [PasskeyController::class, 'store'])->middleware('throttle:20,1')->name('admin.passkeys.store');
    Route::delete('profile/passkeys/{passkey}', [PasskeyController::class, 'destroy'])->whereNumber('passkey')->name('admin.passkeys.destroy');

    Route::get('homepage', [HomepageController::class, 'edit'])->name('homepage.edit');
    Route::put('homepage', [HomepageController::class, 'update'])->name('homepage.update');
    Route::put('clients/visibility', [ClientController::class, 'updateVisibility'])->name('clients.visibility');
    Route::resource('clients', ClientController::class)->except(['create', 'show', 'edit']);
    Route::resource('team-members', TeamMemberController::class)->except('show');
    Route::resource('blogs', BlogController::class)->except('show');
    Route::resource('projects', ProjectController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('product-categories', ProductCategoryController::class)->except(['create', 'show', 'edit']);
    Route::resource('pages', PageController::class);
    Route::resource('menus', MenuController::class)->except(['create', 'show', 'edit']);
    Route::post('menus/reorder', [MenuController::class, 'reorder'])->name('menus.reorder');
    Route::put('menus/{menu}/visibility', [MenuController::class, 'updateVisibility'])->name('menus.visibility');
    Route::post('menus/{menu}/copy', [MenuController::class, 'copy'])->name('menus.copy');
    Route::resource('accessibilities', AccessibilityController::class)->except(['show']);
    Route::get('emails/trash', [EmailController::class, 'trash'])->name('emails.trash');
    Route::patch('emails/{email}/restore', [EmailController::class, 'restore'])->withTrashed()->name('emails.restore');
    Route::delete('emails/{email}/forever', [EmailController::class, 'forceDestroy'])->withTrashed()->name('emails.force-destroy');
    Route::resource('emails', EmailController::class)->only(['index', 'show', 'destroy']);
    Route::post('emails/{email}/reply', [EmailController::class, 'reply'])
        ->name('emails.reply');

    Route::patch('messages/{email}/read', [EmailController::class, 'mark_as_read'])
        ->name('messages.read');
    Route::patch('messages/{email}/fav', [EmailController::class, 'fav'])
        ->name('messages.fav');

    Route::controller(SettingController::class)->group(function (): void {
        Route::get('settings', 'index')->name('settings.index');
        Route::put('settings/update', 'update')->name('settings.update');
    });
});
