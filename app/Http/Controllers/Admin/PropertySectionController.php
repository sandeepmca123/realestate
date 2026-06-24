<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PropertySection;
use App\Models\PropertyView;

class PropertySectionController extends Controller
{
    public function index()
    {
        $PropertySections = PropertySection::all();
        return view('admin.property-sections.index', compact('PropertySections'));
    }

    public function create()
    {
        return view('admin.property-sections.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);
    
        PropertySection::create($request->all());
        return redirect()->route('admin.property-sections.index')->with('success', 'Property Type added!');
    }
    
    public function update(Request $request, PropertySection $PropertySection)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);
    
        $PropertySection->update($request->all());
        return redirect()->route('admin.property-sections.index')->with('success', 'Property Type updated!');
    }

    public function edit($id)
    {
        $PropertySection = PropertySection::findOrFail($id);
        return view('admin.property-sections.edit', compact('PropertySection'));
    }

    public function destroy($id)
    {
        PropertySection::findOrFail($id)->delete();
        return redirect()->route('admin.property-sections.index');
    }
}