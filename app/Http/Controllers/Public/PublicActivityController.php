<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Activity;

class PublicActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::query()
            ->latest('event_date')
            ->get();

        return view('activity.index', compact('activities'));
    }

    public function show($slug)
    {
        $activity = Activity::where('slug', $slug)->firstOrFail();

        return view('activity.show', compact('activity'));
    }
}
