<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Lead;
use App\Models\Plot;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalLeads' => Lead::count(),
            'totalCustomers' => Customer::count(),
            'totalPlots' => Plot::count(),
            'totalBookings' => Booking::count(),
            'totalRevenue' => Booking::sum('booking_amount'),
            'upcomingFollowups' => Lead::whereNotNull('next_followup_at')->where('next_followup_at', '>=', now())->count(),
            'plotAvailability' => [
                'Available' => Plot::where('status', 'Available')->count(),
                'Hold' => Plot::where('status', 'Hold')->count(),
                'Sold' => Plot::where('status', 'Sold')->count(),
            ],
        ];

        return view('dashboard.index', compact('stats'));
    }

    public function reports()
    {
        return view('reports.index', [
            'salesReport' => Booking::selectRaw('DATE(booking_date) as day, SUM(booking_amount) as amount')->groupBy('day')->get(),
            'leadConversion' => Lead::selectRaw('status, COUNT(*) as total')->groupBy('status')->get(),
        ]);
    }
}
