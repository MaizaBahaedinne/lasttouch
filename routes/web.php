<?php

use App\Http\Middleware\SetSiteLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$locales = array_keys(config('company.locales'));

Route::get('/', fn (Request $request) => redirect()
    ->route('home', ['locale' => $request->getPreferredLanguage($locales)])
    ->setVary('Accept-Language'));

Route::prefix('{locale}')
    ->whereIn('locale', $locales)
    ->middleware(SetSiteLocale::class)
    ->group(function () {
        Route::view('/', 'site.home')->name('home');
    });

// Maquettes de la vitrine a comparer : visibles en local seulement, a supprimer apres le choix.
if (app()->isLocal()) {
    Route::view('/prototypes', 'prototypes.index');
    Route::get('/prototypes/{name}', function (string $name) {
        app()->setLocale('fr');

        return view("prototypes.$name", require resource_path('views/prototypes/data.php'));
    })->whereIn('name', ['mur', 'appartement', 'matieres']);
}
