<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\User;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packages = Package::latest()->get();
        return view('admin.packages.index', compact('packages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $agents = User::where('role_id', 2)->get();
        return view('admin.packages.create', compact('agents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'agent_id' => 'required',
            'name' => 'required',
            'price' => 'required',
            'listing_limit' => 'required',
            'duration_days' => 'required',
        ]);

        Package::create([
            'agent_id' => $request->agent_id,
            'name' => $request->name,
            'price' => $request->price,
            'listing_limit' => $request->listing_limit,
            'duration_days' => $request->duration_days,
            'description' => $request->description,
            'status' => 'active',
        ]);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package created');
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
        $package = Package::find($id);
        $agents = User::where('role_id', 2)->get();
        return view('admin.packages.edit', compact('package','agents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'agent_id' => 'required',
            'name' => 'required',
            'price' => 'required',
            'listing_limit' => 'required',
            'duration_days' => 'required',
        ]);

        $package = Package::find($id);
        
        $package->update([
            'agent_id' => $request->agent_id,
            'name' => $request->name,
            'price' => $request->price,
            'listing_limit' => $request->listing_limit,
            'duration_days' => $request->duration_days,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function updateStatus(Request $request, $id)
    {
        Package::where('id', $id)->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Package status updated successfully!');
    }
}
