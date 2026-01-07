<?php

namespace App\Http\Controllers;

use App\Models\Event;

class HomeController extends Controller
{
    public function index()
    {
        $upcomingEvents = Event::where('event_date', '>=', now())
            ->orderBy('event_date', 'asc')
            ->take(3)
            ->get();

        return view('home', compact('upcomingEvents'));
    }

    public function about()
    {
        return view('about');
    }

    public function ministries()
    {
        return view('ministries');
    }

    public function events()
    {
        return view('events');
    }

    public function contact()
    {
        return view('contact');
    }
}
