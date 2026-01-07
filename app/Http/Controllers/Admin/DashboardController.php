<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Ministry;
use App\Models\Event;
use App\Models\Donation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembers = Member::count();
        $totalMinistries = Ministry::count();
        $totalEvents = Event::count();
        $totalDonations = Donation::sum('amount');

        $recentMembers = Member::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalMembers',
            'totalMinistries',
            'totalEvents',
            'totalDonations',
            'recentMembers'
        ));
    }
}
