<?php

use App\Http\Controllers\Frontend\IndexNowKeyController;
use App\Http\Controllers\Frontend\LlmsTxtController;
use App\Http\Controllers\Frontend\RobotsController;
use App\Http\Controllers\Frontend\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('robots.txt', RobotsController::class)->name('robots');
Route::get('llms.txt', LlmsTxtController::class)->name('llms');
Route::get('{indexNowKey}.txt', IndexNowKeyController::class)->where('indexNowKey', '[A-Za-z0-9-]{8,128}')->name('indexnow.key');

Route::livewire('/', 'pages::home')->name('home');
Route::livewire('en', 'pages::english')->name('english.index');
Route::livewire('accessibility', 'pages::accessibility.index')->name('accessibility.index');
Route::livewire('accessibility/{accessibility:slug}', 'pages::accessibility.show')->name('accessibility.show_detail');
Route::livewire('about', 'pages::pages.show')->name('about');
Route::livewire('contact', 'pages::contact')->name('contact.index');

// Standalone landing pages (intentionally not part of the main navigation).
Route::livewire('headsets', 'pages::headsets')->name('headsets.index');
Route::livewire('translate', 'pages::translate')->name('translate.index');

Route::livewire('projects', 'pages::projects.index')->name('projects.all');
Route::livewire('projects/{project:slug}', 'pages::projects.show')->name('projects.show_detail');

Route::livewire('blogs', 'pages::blogs.index')->name('blogs.all');
Route::livewire('blogs/{blog:slug}', 'pages::blogs.show')->name('blogs.show_detail');

Route::livewire('authors/{teamMember:slug}', 'pages::authors.show')->name('authors.show');

Route::livewire('products', 'pages::products.index')->name('products.all');
Route::livewire('products/{product:slug}', 'pages::products.show')->name('products.show_detail');
Route::livewire('pages/{page:slug}', 'pages::pages.show')->name('pages.show_detail');

Route::get('/googlee4e113795df4f674.html', fn (): string => 'google-site-verification: googlee4e113795df4f674.html');
