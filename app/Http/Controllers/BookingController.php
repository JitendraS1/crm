<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Plot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        return view('bookings.index', ['bookings' => Booking::latest()->paginate(15)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|integer',
            'plot_id' => 'required|integer',
            'booking_amount' => 'required|numeric|min:0',
            'booking_date' => 'required|date',
            'total_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($data): void {
            Booking::create($data);
            Plot::whereKey($data['plot_id'])->update(['status' => 'Sold']);
        });

        return back()->with('success', 'Booking created and plot status updated');
    }
}
