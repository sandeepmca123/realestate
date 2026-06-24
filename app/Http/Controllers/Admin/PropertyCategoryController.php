<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyCategory;
use App\Models\PropertySection;
use Illuminate\Http\Request;

class PropertyCategoryController extends Controller
{
    public function index()
    {
        $categories = PropertyCategory::with(['children.sections', 'sections'])->whereNull('parent_id')
            ->latest()->paginate(10);

        return view('admin.property_category.index', compact('categories'));
    }

    public function create()
    {
        $sections = PropertySection::all();

        $parentCategories = PropertyCategory::whereNull('parent_id')->get();

        return view('admin.property_category.create', compact('sections','parentCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'section_ids' => 'required|array', // multiple sections
            'parent_id' => 'nullable',
        ]);

        $category = PropertyCategory::create([
            'name' => $request->name,
            'parent_id' => $request->parent_id ?? null,
        ]);

        // attach sections (pivot)
        $category->sections()->attach($request->section_ids);

        return redirect()->route('admin.property_category.index')
            ->with('success', 'Category Added Successfully');
    }

    public function edit($id)
    {
        $category = PropertyCategory::with('sections')->findOrFail($id);

        $sections = PropertySection::all();

        $parentCategories = PropertyCategory::whereNull('parent_id')
            ->where('_id', '!=', $id)
            ->get();

        return view('admin.property_category.edit', compact('category','sections','parentCategories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'section_ids' => 'required|array',
            'parent_id' => 'nullable',
        ]);

        $category = PropertyCategory::findOrFail($id);

        $category->update([
            'name' => $request->name,
            'parent_id' => $request->parent_id ?? null,
        ]);

        // sync pivot
        $category->sections()->sync($request->section_ids);

        return redirect()->route('admin.property_category.index')
            ->with('success', 'Category Updated Successfully');
    }

    public function destroy($id)
    {
        $category = PropertyCategory::findOrFail($id);

        // detach pivot first
        $category->sections()->detach();

        $category->delete();

        return redirect()->route('admin.property_category.index')
            ->with('success', 'Category Deleted Successfully');
    }


    // public function getStatusesByTypee(Request $request)
    // {
    //     $typeId = $request->property_typee_id;
    //     $statuses = PropertyCategory::where('property_type_id', (string)$typeId)->get();
        
    //     return response()->json($statuses);
    // }

    public function getCategoriesByTypee(Request $request)
    {
        $typeId = $request->property_type_id;
        if (!$typeId) {
            return response()->json([]);
        }
        $categories = PropertyCategory::where('parent_id', null)
            ->whereIn('section_id', [$typeId])
            ->get();
    
      
        if ($categories->isEmpty()) {
            $statuses = \App\Models\PropertyCategory::whereRaw(['property_type_id' => $typeId])->get();
        }
    
        return response()->json($categories);
    }

    public function getCategoryBySubCat(Request $request)
    {
        $cat_id = $request->section_id;
        $typeId = $request->property_subCat_id;
        if (!$typeId) {
            return response()->json([]);
        }
        $categories = PropertyCategory::where('parent_id', $typeId)
            ->whereIn('section_id', [$cat_id])
            ->get();
    
      
        if ($categories->isEmpty()) {
            $statuses = \App\Models\PropertyCategory::whereRaw(['property_type_id' => $typeId])->get();
        }
    
        return response()->json($categories);
    }
}