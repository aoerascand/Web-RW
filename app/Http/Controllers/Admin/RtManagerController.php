<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RtManager;

class RtManagerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rt_managers = RtManager::latest()->paginate(10);
        return view('admin.rt-managers.index', compact('rt_managers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.rt-managers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'rt_number' => 'required|string',
            'name' => 'required|string',
            'photo' => 'nullable|image',
        ]);
        RtManager::create($request->all());
        return redirect()->route('admin.rt-managers.index');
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
        $rt_manager = RtManager::findOrFail($id);
        return view('admin.rt-managers.edit', compact('rt_manager'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'rt_number' => 'required|string',
            'name' => 'required|string',
            'photo' => 'nullable|image',
        ]);
        $rt_manager = RtManager::findOrFail($id);
        $rt_manager->update($request->all());
        return redirect()->route('admin.rt-managers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $rt_manager = RtManager::findOrFail($id);
        $rt_manager->delete();
        return redirect()->route('admin.rt-managers.index');
    }
}
