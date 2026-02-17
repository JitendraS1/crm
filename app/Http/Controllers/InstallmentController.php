<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use Illuminate\Http\Request;

class InstallmentController extends Controller
{
    public function store(Request $request)
    {
        Installment::create($request->validate([
            'booking_id' => 'required|integer',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]));

        return back()->with('success', 'Installment added');
    }
}
