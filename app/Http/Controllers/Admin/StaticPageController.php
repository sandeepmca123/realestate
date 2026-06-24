<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaticPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StaticPageController extends Controller
{
    // 1. List
    public function index() {
        $pages = StaticPage::orderBy('created_at', 'desc')->get();
        return view('admin.pages.index', compact('pages'));
    }

    // 2.Create 
    public function create() {
        return view('admin.pages.create');
    }

    // 3. Store 
    public function store(Request $request) {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'status' => 'required'
        ]);
        $slug = $request->slug ?: Str::slug($request->title);

        if (StaticPage::where('slug', $slug)->exists()) {
            return redirect()->back()->withInput()->withErrors(['slug' => 'This slug already exists. Please choose another.']);
        }

        StaticPage::create([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'status' => $request->status,
            'meta_keywords' => $request->meta_keywords, 
            'robots' => $request->robots,
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Page Created!');
    }
    
    // 4.  Edit
    public function edit($id) {
        $page = StaticPage::findOrFail($id);
        return view('admin.pages.edit', compact('page'));
    }

    // 5. Update 
    public function update(Request $request, $id) {
        $page = StaticPage::findOrFail($id);
        
        $data = $request->all();
        $data['slug'] = Str::slug($request->slug ?: $request->title);

        $page->update($data);
        return redirect()->route('pages.index')->with('success', 'Page Updated!');
    }

    // 6. Delete 
    public function destroy($id) {
        StaticPage::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Page Deleted!');
    }
}