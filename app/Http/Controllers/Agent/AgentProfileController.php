<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\AgentDetail;
use App\Models\User;
use Illuminate\Http\Request;

class AgentProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $agent = auth()->user();

        $detail = User::with('agentDetail')->find($agent->id);

        return view('agent.profile.edit', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',

            'designation' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'address' => 'nullable|string',

            'experience' => 'nullable|string|max:100',
            'specialization' => 'nullable|string|max:255',

            'bio' => 'nullable|string',

            'agency' => 'nullable|string',
            'license' => 'nullable|string',
            'tax_number' => 'nullable|string',
            'service_area' => 'nullable|string',

            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'youtube' => 'nullable|url',

            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cover_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $agent = auth()->user();

        // Existing image
        $profileImage = $agent->img;

        if ($request->hasFile('profile_image')) {

            $profile = $request->file('profile_image');
            $profileName = time() . '_profile.' . $profile->getClientOriginalExtension();
            $profile->move(public_path('images/agents'), $profileName);
            $profileImage = '/images/agents/' . $profileName;
        }

        // Update agent table
        $agent->update([
            'name'  => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'img'   => $profileImage,
        ]);

        $detail = AgentDetail::firstOrCreate([
            'agent_id' => (string) $agent->_id,
        ]);

        // Agent detail data
        $data = $request->except([
            'full_name',
            'email',
            'phone',
            'profile_image',
            'cover_image',
        ]);

        // Save profile image in AgentDetail also (optional)
        $data['profile_image'] = $profileImage;

        // Cover Image
        if ($request->hasFile('cover_image')) {

            $cover = $request->file('cover_image');
            $coverName = time() . '_cover.' . $cover->getClientOriginalExtension();
            $cover->move(public_path('images/agents'), $coverName);
            $data['cover_image'] = '/images/agents/' . $coverName;
        }

        $detail->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
