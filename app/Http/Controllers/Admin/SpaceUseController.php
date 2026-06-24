<?php

namespace App\Http\Controllers\Admin;

use App\Models\SpaceUse;
use App\Models\PropertySection;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PropertyStatus;

class SpaceUseController extends Controller
{
    public function index()
    {
        $spaceUses = SpaceUse::with('propertyType')->get();
        return view('admin.space_uses.index', compact('spaceUses'));
    }

    public function create()
    {
        $propertyTypes = PropertySection::all();
        return view('admin.space_uses.create', compact('propertyTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'property_type_id' => 'required',
            'icon' => 'nullable|image|max:2048'
        ]);

        $data = $request->except('icon');

        if ($request->hasFile('icon')) {
            $img = $request->file('icon');
            $imageName = time() . '_' . $img->getClientOriginalName();

            $img->move(public_path('/images/icons/'), $imageName);
            $data['icon'] = '/images/icons/'.$imageName;
        }

        SpaceUse::create($data); 
        return redirect()->route('admin.space-uses.index');
    }

    public function edit($id)
    {
        $spaceUse = SpaceUse::findOrFail($id);
        $propertyTypes = PropertySection::all();
        $propertyStatuses =PropertyStatus::all(); 

        return view('admin.space_uses.edit', compact('spaceUse', 'propertyTypes', 'propertyStatuses'));
    }

    public function update(Request $request, $id)
    {
        $spaceUse = SpaceUse::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'property_type_id' => 'required',
            'property_status_id' => 'nullable',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048'
        ]);

    
        $data = $request->only(['name', 'property_type_id', 'property_status_id']);

        if ($request->hasFile('icon')) {

            if ($spaceUse->icon && file_exists(public_path('images/icons/' . $spaceUse->icon))) {
                unlink(public_path('/images/icons/' . $spaceUse->icon));
            }

            $imageName = time() . '_' . $request->file('img')->getClientOriginalName();
            $request->file('img')->move(public_path('/images/icons/'), $imageName);

            $data['icon'] = '/images/icons/'.$imageName;
        }

        $spaceUse->update($data);

        return redirect()->route('admin.space-uses.index')
            ->with('success', 'Updated successfully!');
    }

    public function destroy($id)
    {
        $spaceUse = SpaceUse::findOrFail($id);

        if ($spaceUse->icon && file_exists(public_path('images/icons/' . $spaceUse->icon))) {
            unlink(public_path('/images/icons/' . $spaceUse->icon));
        }

        $spaceUse->delete();
        return redirect()->route('admin.space-uses.index')->with('success', 'Deleted successfully!');
    }
        
        
    public function getSpaceUsesByStatus(Request $request)
    {
        $sectionId = $request->section_id;
        $statusId = $request->property_status_id;
    
        if (!$statusId || $statusId == "") {
            return response()->json([]);
        }
        $subCategories = PropertyCategory::where('parent_id', $statusId)
            ->whereIn('section_id', [$sectionId])
            ->get();
    
        if ($subCategories->isEmpty() && $statusId !== 'undefined') {  
        }
    
        return response()->json($subCategories);
    }

    public function getSpaceUsesByType(Request $request)
    {
        $typeId = $request->property_type_id;

        if (!$typeId) {
            return response()->json([]);
        }
    
        $spaceUses = SpaceUse::where('property_type_id', (string)$typeId)->get();
        
        return response()->json($spaceUses);
    }
}
