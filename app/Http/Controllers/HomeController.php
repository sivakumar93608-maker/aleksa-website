<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Event;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredBlogs = Blog::where('published', true)
            ->latest()
            ->limit(3)
            ->get();

        $upcomingEvents = Event::where('published', true)
            ->where('event_date', '>=', now())
            ->orderBy('event_date')
            ->limit(3)
            ->get();

        return view('index', compact('featuredBlogs', 'upcomingEvents'));
    }

    public function about(): View
    {
        return view('about');
    }

    public function services(): View
    {
        $services = [
            [
                'id' => 1,
                'title' => 'Application Development',
                'description' => 'Custom software solutions tailored to your business needs.',
                'icon' => '💻',
            ],
            [
                'id' => 2,
                'title' => 'Application Maintenance',
                'description' => 'Ongoing support and maintenance for your applications.',
                'icon' => '🔧',
            ],
            [
                'id' => 3,
                'title' => 'Web-Based Applications',
                'description' => 'Scalable web applications built with modern technologies.',
                'icon' => '🌐',
            ],
            [
                'id' => 4,
                'title' => 'Mobile Application Development',
                'description' => 'Native and cross-platform mobile app development.',
                'icon' => '📱',
            ],
            [
                'id' => 5,
                'title' => 'Software Training',
                'description' => 'Professional training programs for your team.',
                'icon' => '📚',
            ],
            [
                'id' => 6,
                'title' => 'Internship Programs',
                'description' => 'Mentorship and hands-on learning opportunities.',
                'icon' => '👨‍💼',
            ],
        ];

        return view('services', compact('services'));
    }

    public function contact(): View
    {
        return view('contact');
    }

    public function pricing(): View
    {
        return view('pricing');
    }

    public function team(): View
    {
        return view('team');
    }

    public function faq(): View
    {
        return view('faq');
    }
}
