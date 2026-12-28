<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\SetSiteLocale;
use Illuminate\Support\Facades\Route;

// L'anglais est la langue de base ; les visiteurs changent de langue dans le menu.
Route::permanentRedirect('/', '/en');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap']);

// PDF d'un devis ou d'une facture : lien signe, valable un temps limite.
Route::get('/documents/{type}/{id}', DocumentController::class)->name('document')
    ->whereIn('type', ['quote', 'invoice'])->whereNumber('id')->middleware(['signed', 'throttle:30,1']);

Route::prefix('{locale}')
    ->whereIn('locale', array_keys(config('company.locales')))
    ->middleware(SetSiteLocale::class)
    ->group(function () {
        Route::get('/', [SiteController::class, 'home'])->name('home');
        Route::view('/services', 'site.services')->name('services');
        Route::get('/services/{service}', [SiteController::class, 'service'])->name('service')
            ->whereIn('service', str_replace('_', '-', config('company.services')));
        Route::get('/projects', [SiteController::class, 'projects'])->name('projects');
        Route::view('/about', 'site.about')->name('about');
        // Pour l'equipe et les imprimeurs : hors menu, hors sitemap, lien dans /admin.
        Route::view('/brand', 'site.brand')->name('brand');
        Route::view('/privacy', 'site.privacy')->name('privacy');
        Route::view('/contact', 'site.contact')->name('contact');
        Route::post('/contact', [SiteController::class, 'quote'])->name('quote')->middleware('throttle:6,1');
    });
