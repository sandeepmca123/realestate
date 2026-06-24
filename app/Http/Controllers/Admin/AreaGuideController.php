<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AreaGuide;
use Illuminate\Support\Str;
use Auth;

class AreaGuideController extends Controller
{
    public function index()
    {
        $guides = AreaGuide::orderBy('_id', 'desc')->paginate(10);
        return view('admin.area_guides.index', compact('guides'));
    }

    public function view($id)
    {
        $guide = AreaGuide::findOrFail($id);
        return view('admin.area_guides.view', compact('guide'));
    }
    
    public function create()
    {
        return view('admin.area_guides.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'transport' => 'nullable|string',
            'price_trends' => 'nullable|string',
            'amenities' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $data = $request->only('title','description','status','transport','amenities','price_trends');
        $data['slug'] = Str::slug($request->title);
        $data['created_by'] = Auth::id();
        AreaGuide::create($data);

        return redirect()->route('admin.area-guides.index')->with('success','Area Guide created!');
    }

    public function edit($id)
    {
        $guide = AreaGuide::findOrFail($id);
        return view('admin.area_guides.form', compact('guide'));
    }

    public function update(Request $request, $id)
    {
        $guide = AreaGuide::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|boolean',
            'transport' => 'nullable|string',
            'price_trends' => 'nullable|string',
            'amenities' => 'nullable|string',
        ]);

        $data = $request->only('title','description','status', 'transport', 'price_trends','amenities');
        $data['slug'] = Str::slug($request->title);

        $guide->update($data);

        return redirect()->route('admin.area-guides.index')->with('success','Area Guide updated!');
    }

    public function destroy($id)
    {
        $guide = AreaGuide::findOrFail($id);
        $guide->delete();

        return redirect()->route('admin.area-guides.index')->with('success','Deleted successfully!');
    }
}