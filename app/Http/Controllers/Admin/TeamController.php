<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\User;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Team::with('agent');

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")

                ->orWhereHas('agent', function ($agent) use ($search) {
                        $agent->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                });

            });
        }

        $teams = $query->latest()->paginate(10);

        return view('admin.team.index', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $agents = User::where('role_id', 2)->get();
        return view('admin.team.create', compact('agents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'agent_id' => 'required',
            'name' => 'required',
            'photo' => 'required|image|mimes:jpg,jpeg,png'
        ]);

        $imageName = null;
        if ($request->hasFile('photo')) {
            $img = $request->file('photo');
            $imageName = time() . '_' . $img->getClientOriginalName();

            $img->move(public_path('/images/team/'), $imageName);
        }

        Team::create([
            'user_id' => $request->agent_id,
            'name' => $request->name,
            'photo' => '/images/team/'.$imageName
        ]);

        return redirect()->route('admin.team.index');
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
    public function edit(string $id)
    {
        $agents = User::where('role_id', 2)->get();
        $team = Team::find($id);
        return view('admin.team.edit', compact('agents','team'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'agent_id' => 'required',
            'name' => 'required',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        $team = Team::find($id);

        if ($request->hasFile('photo')) {

            if ($team->photo && file_exists(public_path('images/team/' . $team->photo))) {
                unlink(public_path('/images/team/' . $team->photo));
            }
            $imageName = time() . '_' . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('/images/team/'), $imageName);

            $team->photo = '/images/team/'.$imageName;
        }

        $team->user_id = $request->agent_id;
        $team->name = $request->name;
        $team->save();

        return redirect()->route('admin.team.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        TeamMember::find($id)->delete();
        return back();
    }
}
