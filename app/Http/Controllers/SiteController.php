<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuoteRequest;
use App\Models\Lead;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', ['projects' => Project::published()->limit(5)->get()]);
    }

    public function service(string $locale, string $service): View
    {
        $key = str_replace('-', '_', $service);

        return view('site.service', [
            'service' => $key,
            'projects' => Project::published()->where('service', $key)->limit(6)->get(),
        ]);
    }

    public function projects(): View
    {
        return view('site.projects', ['projects' => Project::published()->get()]);
    }

    public function quote(QuoteRequest $request): RedirectResponse
    {
        $done = redirect()->to(route('contact').'#quote')->with('sent', true);

        // Champ invisible pour les visiteurs : seuls les robots le remplissent.
        if ($request->filled('website')) {
            return $done;
        }

        Lead::create([
            ...$request->safe()->except('photos'),
            'photos' => array_map(fn ($photo) => $photo->store('leads', 'local'), $request->file('photos', [])),
            'locale' => app()->getLocale(),
        ]);

        return $done;
    }

    public function sitemap(): Response
    {
        return response()->view('site.sitemap')->header('Content-Type', 'application/xml');
    }
}
