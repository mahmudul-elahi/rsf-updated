<?php

use App\Http\Controllers\Frontend\AccessibilityController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HeadsetLandingController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\ProjectController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Http\Controllers\Frontend\TranslationLandingController;
use Illuminate\Support\Facades\Route;

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('accessibility', [AccessibilityController::class, 'index'])->name('accessibility.index');
Route::get('accessibility/{accessibility:slug}', [AccessibilityController::class, 'show'])->name('accessibility.show_detail');
Route::get('contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('contact', [ContactController::class, 'store'])->name('contact.store');

// Standalone landing pages (intentionally not part of the main navigation).
Route::get('headsets', [HeadsetLandingController::class, 'index'])->name('headsets.index');
Route::post('headsets', [HeadsetLandingController::class, 'store'])->name('headsets.store');
Route::get('translate', [TranslationLandingController::class, 'index'])->name('translate.index');
Route::post('translate', [TranslationLandingController::class, 'store'])->name('translate.store');

Route::get('projects', [ProjectController::class, 'index'])->name('projects.all');
Route::get('projects/search', [ProjectController::class, 'search'])->name('projects.search');
Route::get('projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show_detail');

Route::get('blogs', [BlogController::class, 'index'])->name('blogs.all');
Route::get('blogs/search', [BlogController::class, 'search'])->name('blogs.search');
Route::get('blogs/{blog:slug}', [BlogController::class, 'show'])->name('blogs.show_detail');

Route::get('products', [ProductController::class, 'index'])->name('products.all');
Route::get('products/search', [ProductController::class, 'search'])->name('products.search');
Route::get('products/{product:slug}', [ProductController::class, 'show'])->name('products.show_detail');
Route::get('pages/{page:slug}', [PageController::class, 'show'])->name('pages.show_detail');

Route::get('/googlee4e113795df4f674.html', function () {
    return 'google-site-verification: googlee4e113795df4f674.html';
});
