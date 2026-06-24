<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Filter;
use App\Models\PropertySection;
use App\Models\PropertyCategory;

class FilterController extends Controller
{
    public function index()
    {
        $filters = Filter::latest()->get();
        return view('admin.filters.index', compact('filters'));
    }

    public function create()
    {
        $sections = PropertySection::all();
        $categories = PropertyCategory::whereNull('parent_id')->get();
        $subCategories = PropertyCategory::whereNotNull('parent_id')->get();

        return view('admin.filters.create', compact('sections', 'categories', 'subCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'section_id' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'nullable',
            'field_type' => 'required',
            'filter_options' => 'required_if:field_type,single_select,multi_select|array',
        ]);

        // OPTIONS CLEANING
        $options = [];

        if (in_array($request->field_type, ['single_select', 'multi_select'])) {
            $options = array_values(array_filter($request->filter_options ?? []));
        }

        Filter::create([
            'name' => $request->name,
            'section_id' => $request->section_id,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'field_type' => $request->field_type,
            'options' => $options,
        ]);

        return redirect()->route('admin.filters.index')->with('success', 'Filter Created Successfully');
    }

    public function edit($id)
    {
        $filter = Filter::findOrFail($id);
        $sections = PropertySection::all();

        return view('admin.filters.edit', compact(
            'filter',
            'sections'
        ));
    }

    public function update(Request $request, $id)
    {
        $filter = Filter::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'section_id' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'nullable',
            'field_type' => 'required',
            'filter_options' => 'required_if:field_type,single_select,multi_select|array',
        ]);

        $options = [];

        if (in_array($request->field_type, ['single_select', 'multi_select'])) {
            $options = array_values(array_filter($request->filter_options ?? []));
        }

        $filter->update([
            'name' => $request->name,
            'section_id' => $request->section_id,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'field_type' => $request->field_type,
            'options' => $options,
        ]);

        return redirect()->route('admin.filters.index')->with('success', 'Filter Updated Successfully');
    }

    public function destroy($id)
    {
        Filter::findOrFail($id)->delete();

        return redirect()->route('admin.filters.index')->with('success', 'Filter Deleted');
    }

    public function getCategories(Request $request)
    {
        $sectionId = $request->section_id;

        if (!$sectionId) {
            return response()->json([]);
        }

        $categories = PropertyCategory::where('parent_id', null)
            ->whereIn('section_id', [$sectionId]) // IMPORTANT: array match
            ->get();

        return response()->json($categories);
    }

    public function getSubCategories(Request $request)
    {
        $categoryId = $request->category_id;

        if (!$categoryId) {
            return response()->json([]);
        }

        $subCategories = PropertyCategory::where('parent_id', $categoryId)->get();

        return response()->json($subCategories);
    }

    public function getFiltersByTypeAndSpace(Request $request)
    {
        $property_section_id = $request->property_section_id;
        $category_id = $request->prop_cat_id;
        $subCategoryIds = $request->sub_category_id;

        $query = Filter::where('section_id', $property_section_id)
            ->where('category_id', $category_id);

        if (count($subCategoryIds) > 0) {
            $query->where(function ($q) use ($subCategoryIds) {
                $q->whereNull('sub_category_id')
                ->orWhereIn('sub_category_id', $subCategoryIds);
            });
        } else {
            $query->whereNull('sub_category_id');
        }

        $filters = $query->get()->map(function ($filter) {
            return [
                'id' => (string) $filter->id,
                'name' => $filter->name,
                'field_type' => $filter->field_type,
                'options' => $filter->options ?? []
            ];
        });

        return response()->json($filters);
    }

    // // For proprty
    // public function getSpaceUses(Request $request)
    // {

    //     $spaceUses = Filters::where('property_type_id',$request->property_type_id)->get();

    //     return response()->json($spaceUses);

    // }

    // // For Filter form
    // public function getSpaceUsesFilter(Request $request)
    // {
    //     $spaceUses = SpaceUse::where('property_type_id', $request->property_type_id)->get();
    
    //     return response()->json($spaceUses);
    // }


    // // For property form
    // public function getSpaceUses(Request $request)
    // {
    //     $spaceUses = Filter::where('property_type_id', $request->property_type_id)->get();
    
    //     return response()->json($spaceUses);
    // }
    
    // // For filter form
    // public function getSpaceUsesFilter(Request $request)
    // {
    //     $spaceUses = SpaceUse::where('property_type_id', $request->property_type_id)->get();
    
    //     return response()->json($spaceUses);
    // }
    
   
    public function getSpaceUses(Request $request)
    {
        $spaceUses = SpaceUse::where('property_type_id', $request->property_type_id)->get();

        return response()->json([
            'data' => [
                'spaceUses' => $spaceUses
            ]
        ]);
    }

    public function getSpaceUsesFilter(Request $request)
    {
        $spaceUseIds = explode(',', $request->space_use_ids);

        $filters = Filters::where('property_type_id', $request->property_type_id)
                        ->whereIn('space_use', $spaceUseIds)
                        ->get(['_id','name','field_type']);  

        return response()->json($filters);
    }
}