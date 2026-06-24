<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TeamMember;
use App\Models\Team;

class TeamMemberController extends Controller
{

    public function index(Request $request)
    {
        $query = TeamMember::where("agent_id", auth()->user()->id);

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('profession', 'like', "%{$search}%");
            });
        }

        $members = $query->latest()->paginate(10);

        return view('agent.team-member.index', compact('members'));
    }

    public function create()
    {
        $package = \App\Models\AgentPackage::where('agent_id', auth()->id())->where('status', 'active')->first();
        if(!$package){
            return redirect('/');
        }
        $teams = Team::where("user_id", auth()->user()->id)->get();
        return view('agent.team-member.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $package = \App\Models\AgentPackage::where('agent_id', auth()->id())->where('status', 'active')->first();
        if(!$package){
            return redirect('/');
        }
        $request->validate([
            'team_id' => 'required',
            'name' => 'required',
            'profession' => 'required',
            'photo' => 'required|image|mimes:jpg,jpeg,png'
        ]);

        $imageName = null;
        if ($request->hasFile('photo')) {
            $img = $request->file('photo');
            $imageName = time() . '_' . $img->getClientOriginalName();

            $img->move(public_path('/images/team/'), $imageName);
        }

        TeamMember::create([
            'agent_id' => auth()->user()->id,
            'team_id' => $request->team_id,
            'name' => $request->name,
            'profession' => $request->profession,
            'photo' => '/images/team/'.$imageName
        ]);

        return redirect()->route('agent.team-members.index');
    }

    public function edit($id)
    {
        $package = \App\Models\AgentPackage::where('agent_id', auth()->id())->where('status', 'active')->first();
        if(!$package){
            return redirect('/');
        }
        $teams = Team::where("user_id", auth()->user()->id)->get();
        $member = TeamMember::find($id);
        return view('agent.team-member.edit', compact('teams','member'));
    }

    public function update(Request $request, $id)
    {
        $package = \App\Models\AgentPackage::where('agent_id', auth()->id())->where('status', 'active')->first();
        if(!$package){
            return redirect('/');
        }
        $team = TeamMember::find($id);

        if ($request->hasFile('photo')) {

            if ($team->photo && file_exists(public_path('images/team/' . $team->photo))) {
                unlink(public_path('/images/team/' . $team->photo));
            }
            $imageName = time() . '_' . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('/images/team/'), $imageName);

            $team->photo = '/images/team/'.$imageName;
        }
        $team->team_id = $request->team_id;
        $team->name = $request->name;
        $team->profession = $request->profession;
        $team->save();

        return redirect()->route('agent.team-members.index');
    }

    public function destroy($id)
    {
        TeamMember::find($id)->delete();
        return back();
    }

}