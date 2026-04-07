<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        $this->authorize('isAdmin');

        $totalBlogs = \App\Models\Blog::count();
        $totalEvents = Event::count();
        $totalRegistrations = Registration::count();
        $upcomingEvents = Event::where('event_date', '>=', now())
            ->orderBy('event_date')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBlogs',
            'totalEvents',
            'totalRegistrations',
            'upcomingEvents'
        ));
    }
}
