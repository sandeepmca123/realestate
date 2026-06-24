<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AgentController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->search;

        $agents = User::where('role_id', 2)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.agents.index', compact('agents'));
    }


    public function create()
    {
        return view('admin.agents.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'phone' => 'nullable',
            'img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imageName = null;

        if ($request->hasFile('img')) {
            $img = $request->file('img');
            $imageName = time() . '_' . $img->getClientOriginalName();

            $img->move(public_path('/images/agents/'), $imageName);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'img' => '/images/agents/'.$imageName,
            'role_id' => 2
        ]);

        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent Added Successfully');
    }

    public function show($id)
    {   
        $agent = User::with('agentDetail', 'properties', 'properties.propertyType', 'teams', 'teams.teamMembers')->findOrFail($id);
        // return $agent;
        return view('admin.agents.show', compact('agent'));
    }

    public function edit($id)
    {
        $agent = User::findOrFail($id);
        return view('admin.agents.edit',compact('agent'));
    }


    public function update(Request $request, $id)
    {
        $agent = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable',
            'password' => 'nullable|min:6',
            'img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only(['name', 'email', 'phone']);

        if ($request->hasFile('img')) {

            if ($agent->img && file_exists(public_path('images/agents/' . $agent->img))) {
                unlink(public_path('/images/agents/' . $agent->img));
            }

            $imageName = time() . '_' . $request->file('img')->getClientOriginalName();
            $request->file('img')->move(public_path('/images/agents/'), $imageName);

            $data['img'] = '/images/agents/'.$imageName;
        }

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        $agent->update($data);

        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent Updated Successfully');
    }


    public function destroy($id)
    {
        $agent = User::findOrFail($id);

        if ($agent->img && file_exists(public_path('images/agents/' . $agent->img))) {
            unlink(public_path('/images/agents/' . $agent->img));
        }

        $agent->delete();

        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent Deleted Successfully');
    }

}