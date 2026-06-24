<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CmsContent;
use Illuminate\Support\Str;

class CmsContentController extends Controller
{
    /**
     *  listing 
     */
    public function index($type)
    {
        $contents = CmsContent::where('type', $type)
                    ->orderBy('_id','desc')
                    ->paginate(10);
    
        return view("admin.cms.index", compact('contents','type'));
    }

    /**
     * create
     */
    public function create($type)
    {
        return view("admin.cms.form", compact('type'));
    }
    
  
    /**
     * Store 
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        $data = $request->only('type', 'title', 'content', 'status');

        $slug = Str::slug($request->title);
        $count = CmsContent::where('slug', 'LIKE', "{$slug}%")->count();
        $data['slug'] = $count ? $slug . '-' . ($count + 1) : $slug;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = uniqid() . '_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/cms_images'), $imageName);
            $data['image'] = '/images/cms_images/'.$imageName;
        }

        CmsContent::create($data);

        return redirect()->route('admin.cms.index', $request->type)
            ->with('success', ucfirst($request->type) . ' created successfully!');
    }

    public function edit($type, $id)
    {
        $content = CmsContent::findOrFail($id);
        return view('admin.cms.form', compact('content', 'type'));
    }


    /**
     * Update
     */
    public function update(Request $request, $type, $id)
    {
        $content = CmsContent::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        $data = $request->only('title', 'content', 'status');

        if ($request->hasFile('image')) {

            if ($content->image && file_exists(public_path('images/cms_images/' . $content->image))) {
                unlink(public_path('images/cms_images/' . $content->image));
            }

            $image = $request->file('image');
            $imageName = uniqid() . '_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/cms_images'), $imageName);
            $data['image'] = '/images/cms_images/'.$imageName;
        }

        $data['slug'] = Str::slug($request->title);

        $content->update($data);

        return redirect()->route('admin.cms.index', $type)
            ->with('success', ucfirst($type) . ' updated successfully!');
    }

    /**
     * Remove 
     */
    public function destroy($id)
    {
        $content = CmsContent::findOrFail($id);
        $type = $content->type;

        if ($content->image) {

            $imagePath = public_path('/images/cms_images/' . $content->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $content->delete();

        return redirect()->route('admin.cms.index', $type)
            ->with('success', ucfirst($type) . ' deleted successfully!');
    }
}