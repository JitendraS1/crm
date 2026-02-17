<?php

namespace App\Http\Controllers;

use App\Models\Plot;
use Illuminate\Http\Request;

class PlotController extends Controller
{
    public function index()
    {
        return view('plots.index', ['plots' => Plot::latest()->paginate(20)]);
    }

    public function store(Request $request)
    {
        Plot::create($request->validate([
            'project_id' => 'required|integer',
            'plot_number' => 'required|string|max:100',
            'size' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:Available,Hold,Sold',
        ]));
        return back()->with('success', 'Plot created');
    }
}
