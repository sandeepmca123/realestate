<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\PropertySection;
use App\Models\SpaceUse;
use App\Models\User;
use App\Models\Filter;
use App\Models\FilterValue;
use App\Models\PropertyCategory;
use App\Models\PropertyView;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Storage;
class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('title', 'like', "%$search%")
                ->orWhere('location', 'like', "%$search%")
                ->orWhere('zip_code', 'like', "%$search%")
                ->orWhere('status', 'like', "%$search%")
                ->orWhereHas('agent', function ($agent) use ($search) {
                    $agent->where('name', 'like', "%$search%");
                })
                ->orWhereHas('propertyType', function ($type) use ($search) {
                    $type->where('name', 'like', "%$search%");
                });
            });
        }

        $properties = $query->orderBy('id', "DESC")->latest()->paginate(10)->withQueryString();

        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        $propertyTypes = PropertySection::all();
        $spaceUses = SpaceUse::all();
        $agents = User::where('role_id', 2)->get();

        return view('admin.properties.create', compact('propertyTypes','spaceUses','agents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'property_type_id' => 'required',
            'property_status_id' => 'nullable',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // =========================
        // SPACE USE FIX
        // =========================
        $spaceUseIds = $request->space_use_id ?? [];

        if (is_string($spaceUseIds)) {
            $spaceUseIds = explode(',', $spaceUseIds);
        }

        $spaceUseIds = array_values(array_unique(array_filter($spaceUseIds)));

        // =========================
        // IMAGES
        // =========================
        $images = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                if ($image && $image->isValid()) {

                    $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                    $image->move(public_path('/images/properties/'), $imageName);

                    $images[] = [
                        'path' => 'images/properties/' . $imageName,
                        'is_primary' => ($index == $request->primary_image)
                    ];
                }
            }
        }

        // =========================
        // NEARBY
        // =========================
        $nearby = [];

        if (is_array($request->nearby_name)) {
            foreach ($request->nearby_name as $i => $name) {
                if (!empty($name)) {
                    $nearby[] = [
                        'name' => $name,
                        'distance' => (float) ($request->nearby_distance[$i] ?? 0)
                    ];
                }
            }
        }

        // =========================
        // CREATE PROPERTY
        // =========================
        $property = Property::create([
            'title' => $request->title,
            'highlights' => $request->highlights,
            'description' => $request->description,
            'about_owner' => $request->about_owner,
            'property_overview' => $request->property_overview,

            'property_cat_id' => $request->property_status_id,
            'property_section_id' => $request->property_type_id,

            'space_use_id' => $spaceUseIds,

            'agent_id' => $request->agent_id,

            'location' => $request->location,
            'additional_location' => $request->additional_location,
            'city' => $request->city,
            'country' => $request->country,
            'zip_code' => $request->zip_code,
            'latitude' => (float) $request->latitude,
            'longitude' => (float) $request->longitude,

            'building_size' => (int) $request->building_size,
            'building_size_unit' => $request->building_size_unit,
            'land_size' => (int) $request->land_size,
            'land_size_unit' => $request->land_size_unit,
            'total_space_available' => (int) $request->total_space_available,
            'total_size_unit' => $request->total_size_unit,

            'sale_price' => $request->price ? (float) $request->price : null,
            'cap_rate' => $request->cap_rate ? (float) $request->cap_rate : null,
            'year_built' => (int) $request->year_built,

            'monthly_rent' => $request->monthly_rent ? (float) $request->monthly_rent : null,
            'annual_expenses' => $request->annual_expenses ? (float) $request->annual_expenses : null,

            'space_amenities' => $request->space_amenities,
            'building_features' => implode(',', $request->building_features ?? []),

            'nearby' => $nearby,

            'parking_available' => (int) ($request->parking_available ?? 0),
            'parking_ratio' => (float) ($request->parking_ratio ?? 0),

            'image' => $images,
            'status' => 'active',
        ]);

        // =========================
        // FILTER VALUES
        // =========================
        if ($request->has('filters')) {
            foreach ($request->filters as $filterId => $value) {
                if (!empty($value)) {
                    FilterValue::create([
                        'property_id' => (string) $property->_id,
                        'filter_id' => (string) $filterId,
                        'values' => is_array($value) ? $value : (string) $value
                    ]);
                }
            }
        }

        return redirect()->route('admin.properties.index')->with('success', 'Property created successfully');
    }
    

    public function edit($id)
    {
        $property = Property::findOrFail($id);

        $propertyTypes = PropertySection::all();
        $spaceUses = SpaceUse::all();
        $propertyStatus = PropertyCategory::all();
        $agents = User::where('role_id', 2)->get();

        $filters = Filter::where('property_type_id', (string)$property->property_section_id)->get();

        $propertyFilters = FilterValue::where('property_id', (string)$property->_id)->get();

        $savedFilters = [];

        foreach ($propertyFilters as $item) {
            $savedFilters[(string)$item->filter_id] = $item->values;
        }

        // ✅ IMPORTANT (for blade checkbox checked)
        $selectedSpaceUses = is_array($property->space_use_id)
            ? $property->space_use_id
            : [];

        return view('admin.properties.edit', compact(
            'property',
            'propertyTypes',
            'spaceUses',
            'agents',
            'filters',
            'savedFilters',
            'propertyStatus',
            'selectedSpaceUses'
        ));
    }

    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'property_type_id' => 'required',
            'property_status_id' => 'nullable',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // =========================
        // FIX SPACE USE IDS
        // =========================
        $spaceUseIds = $request->space_use_id ?? [];

        if (is_string($spaceUseIds)) {
            $spaceUseIds = explode(',', $spaceUseIds);
        }

        $spaceUseIds = array_values(array_unique(array_filter($spaceUseIds)));

        // =========================
        // EXISTING IMAGES
        // =========================
        $images = $property->image ?? [];

        if ($request->has('delete_images')) {

            $images = array_filter($images, function ($img) use ($request) {

                if (in_array($img['path'], $request->delete_images)) {

                    $fullPath = public_path($img['path']);

                    if (file_exists($fullPath)) {
                        unlink($fullPath);
                    }

                    return false;
                }

                return true;
            });

            $images = array_values($images);
        }

        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $index => $image) {

                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                $image->move(public_path('images/properties'), $imageName);

                $images[] = [
                    'path' => 'images/properties/' . $imageName,
                    'is_primary' => false
                ];
            }
        }

        if (!empty($images)) {
            foreach ($images as $i => $img) {
                $images[$i]['is_primary'] = ($i == ($request->primary_image ?? 0));
            }
        }

        // =========================
        // NEARBY
        // =========================
        $nearby = [];

        if (is_array($request->nearby_name)) {
            foreach ($request->nearby_name as $i => $name) {
                if (!empty($name)) {
                    $nearby[] = [
                        'name' => $name,
                        'distance' => (float) ($request->nearby_distance[$i] ?? 0)
                    ];
                }
            }
        }

        // =========================
        // UPDATE PROPERTY
        // =========================
        $property->update([
            'title' => $request->title,
            'highlights' => $request->highlights,
            'description' => $request->description,
            'about_owner' => $request->about_owner,
            'property_overview' => $request->property_overview,

            'property_cat_id' => $request->property_status_id,
            'property_section_id' => $request->property_type_id,

            'space_use_id' => (array) $spaceUseIds,

            'agent_id' => $request->agent_id,

            'location' => $request->location,
            'additional_location' => $request->additional_location,
            'city' => $request->city,
            'country' => $request->country,
            'zip_code' => $request->zip_code,
            'latitude' => (float) $request->latitude,
            'longitude' => (float) $request->longitude,

            'building_size' => (int) $request->building_size,
            'building_size_unit' => $request->building_size_unit,
            'land_size' => (int) $request->land_size,
            'land_size_unit' => $request->land_size_unit,
            'total_space_available' => (int) $request->total_space_available,
            'total_size_unit' => $request->total_size_unit,

            'sale_price' => (float) $request->sale_price,
            'cap_rate' => (float) $request->cap_rate,
            'year_built' => (int) $request->year_built,

            'monthly_rent' => (float) $request->monthly_rent,
            'annual_expenses' => (float) $request->annual_expenses,

            'space_amenities' => $request->space_amenities,
            'building_features' => implode(',', $request->building_features ?? []),

            'nearby' => $nearby,

            'parking_available' => (int) $request->parking_available,
            'parking_ratio' => (float) $request->parking_ratio,

            'image' => $images,
        ]);

        // =========================
        // FILTER VALUES RESET
        // =========================
        FilterValue::where('property_id', (string)$property->_id)->delete();

        if ($request->has('filters')) {
            foreach ($request->filters as $filterId => $value) {
                if (!empty($value)) {
                    FilterValue::create([
                        'property_id' => (string) $property->_id,
                        'filter_id' => (string) $filterId,
                        'values' => is_array($value) ? $value : (string) $value
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Property updated successfully');
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);

        if (!empty($property->image) && is_array($property->image)) {

            foreach ($property->image as $img) {

                $oldPath = public_path($img['path']);

                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
        }

        \App\Models\FilterValue::where('property_id', (string)$property->_id)->delete();

        $property->delete();

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Property Deleted Successfully');
    }

    public function show($id)
    {
        $property = Property::with("agent", "propertyType")->findOrFail($id);
        // return $property;
        // unique session key
        $viewed = session()->get('viewed_properties', []);

        if (!in_array($id, $viewed)) {

            PropertyView::create([
                'property_id' => $id,
                'agent_id' => (string) $property->agent_id,
                'user_id' => Auth::id()
            ]);

            // session
            session()->push('viewed_properties', $id);
        }

        return view('admin.properties.show', compact('property'));
    }
        




    public function spaceUsesByType(Request $request)
    {
        $propertyTypeId = $request->property_type_id;

        if (!$propertyTypeId) {
            return response()->json([
                'status' => false,
                'message' => 'Property type id is required',
                'data' => []
            ]);
        }

        
        $primarySpaces = \App\Models\SpaceUse::where('property_type_id', $propertyTypeId)
            ->get()
            ->mapWithKeys(fn($space) => [ (string)$space->_id => [
                '_id' => (string)$space->_id,
                'name' => $space->name
            ] ]);

        $filters = \App\Models\Filter::where('property_type_id', $propertyTypeId)->get();

        $allSpaceIds = $filters->pluck('space_use')
            ->flatten()
            ->unique()
            ->values()
            ->toArray();

        $additionalSpaces = \App\Models\Filter::whereIn('_id', $allSpaceIds)
            ->get()
            ->mapWithKeys(fn($space) => [ (string)$space->_id => [
                '_id' => (string)$space->_id,
                'name' => $space->name
            ] ]);

        
        $allSpaces = $primarySpaces->merge($additionalSpaces)->values();

        return response()->json([
            'status' => true,
            'message' => 'Data fetched successfully',
            'data' => [
                'spaceUses' => $allSpaces
            ]
        ]);
    }

    public function setFeatured(Request $request, $id)
    {
        Property::where('_id', $id)->update([
            'featured_until' => $request->featured_until
        ]);

        return response()->json(['success' => true]);
    }

    public function removeFeatured($id)
    {
        Property::where('_id', $id)->update([
            'featured_until' => null
        ]);

        return response()->json(['success' => true]);
    }

    public function updateStatus(Request $request, $id)
    {
        Property::where('_id', $id)->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Property status updated successfully!');
    }
}
