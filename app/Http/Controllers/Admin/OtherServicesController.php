<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OtherService;
use Illuminate\Http\Request;

class OtherServicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = OtherService::latest()->get();
        return view('admin.other-services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.other-services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string',
            'icon' => 'required|string',
        ]);

        $data = $request->all();

        $data['features'] = array_values(array_filter($request->features ?? []));

        OtherService::create($data);

        return redirect()->route('admin.other-services.index')->with('success', 'Service created successfully');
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
        $service = OtherService::findOrFail($id);
        return view('admin.other-services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $service = OtherService::findOrFail($id);

        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string',
            'icon' => 'required|string',
        ]);

        $data = $request->all();

        $data['features'] = array_values(array_filter($request->features ?? []));

        $service->update($data);

        return redirect()->route('admin.other-services.index')->with('success', 'Service updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $service = OtherService::findOrFail($id);
        $service->delete();

        return redirect()->route('admin.other-services.index')->with('success', 'Service deleted successfully');
    }
}
