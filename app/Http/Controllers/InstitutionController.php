<?php

namespace App\Http\Controllers;

use App\Models\Institution;

class InstitutionController extends Controller
{
    public function show(Institution $institution)
    {
        abort_if(! $institution->is_active, 404);

        $institution->load([
            'staff' => fn ($query) => $query->where('is_active', true)->latest(),
            'galleries' => fn ($query) => $query->where('is_published', true)->latest()->take(6),
            'programs' => fn ($query) => $query->where('is_active', true)->latest(),
            'institutionAchievements' => fn ($query) => $query->where('is_active', true)->latest(),
            'events' => fn ($query) => $query
                ->where('is_active', true)
                ->orderBy('event_date'),
        ]);

        $nextEvent = $institution->events()
            ->where('is_active', true)
            ->whereDate('event_date', '>=', now())
            ->orderBy('event_date')
            ->first();

        return view('pages.institution-detail', compact(
            'institution',
            'nextEvent'
        ));
    }
}