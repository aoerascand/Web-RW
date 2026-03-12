<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FloodAlert;

class FloodAlertController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $flood_alerts = FloodAlert::latest()->paginate(10);
        return view('admin.flood-alerts.index', compact('flood_alerts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.flood-alerts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'status' => 'required|string',
            'description' => 'required|string',
        ]);
        FloodAlert::create($request->all());
        return redirect()->route('admin.flood-alerts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $flood_alert = FloodAlert::findOrFail($id);
        return view('admin.flood-alerts.edit', compact('flood_alert'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FloodAlert $flood_alert)
    {
        $request->validate([
            'status' => 'required|string',
            'description' => 'required|string',
        ]);
        $flood_alert->update($request->all());
        return redirect()->route('admin.flood-alerts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $flood_alert = FloodAlert::findOrFail($id);
        $flood_alert->delete();
        return redirect()->route('admin.flood-alerts.index');
    }
}
