<?php

namespace App\Http\Controllers\Agent;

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
        $query = Team::where("user_id", auth()->user()->id)->with("agent");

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

        return view('agent.team.index', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $package = \App\Models\AgentPackage::where('agent_id', auth()->id())->where('status', 'active')->first();
        if(!$package){
            return redirect('/');
        }
        $agents = User::where('id', auth()->user()->id)->get();
        return view('agent.team.create', compact('agents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $package = \App\Models\AgentPackage::where('agent_id', auth()->id())->where('status', 'active')->first();
        if(!$package){
            return redirect('/');
        }
        $request->validate([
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
            'user_id' => auth()->user()->id,
            'name' => $request->name,
            'photo' => '/images/team/'.$imageName
        ]);

        return redirect()->route('agent.team.index');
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
        $package = \App\Models\AgentPackage::where('agent_id', auth()->id())->where('status', 'active')->first();
        if(!$package){
            return redirect('/');
        }
        $agents = User::where('id', auth()->user()->id)->get();
        $team = Team::find($id);
        return view('agent.team.edit', compact('agents','team'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $package = \App\Models\AgentPackage::where('agent_id', auth()->id())->where('status', 'active')->first();
        if(!$package){
            return redirect('/');
        }
        $team = Team::find($id);

        if ($request->hasFile('photo')) {

            if ($team->photo && file_exists(public_path('images/team/' . $team->photo))) {
                unlink(public_path('/images/team/' . $team->photo));
            }
            $imageName = time() . '_' . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('/images/team/'), $imageName);

            $team->photo = '/images/team/'.$imageName;
        }

        $team->name = $request->name;
        $team->save();

        return redirect()->route('agent.team.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Team::find($id)->delete();
        return back();
    }
}
