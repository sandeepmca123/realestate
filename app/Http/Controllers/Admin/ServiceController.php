<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    // List all services
    public function index()
    {
        $services = Service::all();
        return view('admin.services.index', compact('services'));
    }

    // Show create form
    public function create()
    {
        return view('admin.services.create');
    }

    // Store new service
    public function store(Request $request)
    {
        $request->validate([
            'section' => 'required|string',
            'title' => 'required|string',
            'description' => 'required|string',
            'img' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('img')) {
            $img = $request->file('img');
            $imageName = time() . '_' . $img->getClientOriginalName();
            $img->move(public_path('/images/services/'), $imageName);

            $data['icon'] = '/images/services/' . $imageName;
        }

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully!');
    }

    // Show edit form
    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    // Update service
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'section' => 'required|string',
            'title' => 'required|string',
            'description' => 'required|string',
            'img' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('img')) {

            if ($service->img && file_exists(public_path('images/services/' . $service->img))) {
                unlink(public_path('/images/services/' . $service->img));
            }

            $imageName = time() . '_' . $request->file('img')->getClientOriginalName();
            $request->file('img')->move(public_path('/images/services/'), $imageName);

            $data['icon'] = '/images/services/'.$imageName;
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully!');
    }

    // Delete service
    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully!');
    }
}