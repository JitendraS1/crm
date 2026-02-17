<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index()
    {
        return view('leads.index', ['leads' => Lead::latest()->paginate(15)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'source' => 'required|in:Website,Facebook,WhatsApp,Call',
            'status' => 'required|in:New,Contacted,Interested,Visit Scheduled,Won,Lost',
            'assigned_to' => 'nullable|integer',
        ]);

        Lead::create($data);

        return redirect()->route('leads.index')->with('success', 'Lead created');
    }

    public function update(Request $request, Lead $lead)
    {
        $lead->update($request->all());
        return back()->with('success', 'Lead updated');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return back()->with('success', 'Lead deleted');
    }
}
