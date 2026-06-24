<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Information;
use Illuminate\Http\Request;

class InformationController extends Controller
{
    public function index() {

        $infos = Information::all();
        return view('admin.information.index', compact('infos'));
    }

    public function create() {

        return view('admin.information.create');
    }

   
    private function formatLink($url)
    {
        if (!$url) return null;

        $url = str_replace('linkdin', 'linkedin', $url);
       
        if (!str_starts_with($url, 'http')) {
            $url = 'https://' . $url;
        }

        return $url;
    }

    public function store(Request $request)
    {
        $data = $request->only([
            'title',
            'address',
            'phone',
            'email',
            'location_type',
            'location',
            'short_description'
        ]);

        
        $socialLinks = [];
        foreach ($request->social_links ?? [] as $key => $link) {
            if ($link) {
                $socialLinks[$key] = $this->formatLink($link);
            }
        }
        $data['social_links'] = $socialLinks;

        /* Images */
        $images = [];
        if ($request->hasFile('images')) {

            $file = $request->file('images');
            foreach($request->file('images') as $img){
                $fileName = time() . '_image_' . $img->getClientOriginalName();
                $img->move(public_path('/images/information/'), $fileName);
                $images[] = 'images/information/' . $fileName;
            }
        }

        $data['images'] = $images;

        Information::create($data);

        return redirect()->route('admin.information.index')->with('success','Information Added Successfully');
    }

    public function edit($id) {
        $info = Information::find($id);
        return view('admin.information.edit', compact('info'));
    }

    public function update(Request $request, $id)
    {
        $info = Information::findOrFail($id);

        $data = $request->only([
            'title',
            'address',
            'phone',
            'email',
            'location_type',
            'location',
            'short_description'
        ]);

        if ($request->has('social_links')) {

            $socialLinks = [];

            foreach ($request->social_links as $key => $link) {
                if (!empty($link)) {
                    $socialLinks[$key] = $this->formatLink($link);
                }
            }

            $data['social_links'] = $socialLinks;
        }

        if ($request->hasFile('images')) {

            if (!empty($info->images)) {
                foreach ($info->images as $oldImage) {

                    $oldPath = public_path($oldImage);

                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }   
            }

            $images = [];

            foreach ($request->file('images') as $img) {

                $fileName = time() . '_' . uniqid() . '_' . $img->getClientOriginalName();

                $img->move(public_path('images/information'), $fileName);

                $images[] = 'images/information/' . $fileName;
            }

            $data['images'] = $images;
        }

        $info->update($data);

        return redirect()->route('admin.information.index')->with('success', 'Information updated successfully!');
    }

    public function destroy($id)
    {
        Information::find($id)->delete();
        return back()->with('success','Information deleted!');
    }
}