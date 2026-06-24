<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TeamMember;
use App\Models\Team;
use App\Models\User;

class TeamMemberController extends Controller
{

    public function index(Request $request)
    {
        $query = TeamMember::query();

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('profession', 'like', "%{$search}%");
            });
        }

        $team = $query->latest()->paginate(10);

        return view('admin.team-member.index', compact('team'));
    }

    public function create()
    {
        $teams = Team::all();
        $agents = User::where('role_id', 2)->get();
        return view('admin.team-member.create', compact('teams','agents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'agent_id' => 'required',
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
            'agent_id' => $request->agent_id,
            'team_id' => $request->team_id,
            'name' => $request->name,
            'profession' => $request->profession,
            'photo' => '/images/team/'.$imageName
        ]);

        return redirect()->route('admin.team-members.index');
    }

    public function edit($id)
    {
        $member = TeamMember::find($id);
        $agents = User::where('role_id', 2)->get();
        $teams = Team::all();
        return view('admin.team-member.edit', compact('agents','teams','member'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'agent_id' => 'required',
            'team_id' => 'required',
            'name' => 'required',
            'profession' => 'required',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        $team = TeamMember::find($id);

        if ($request->hasFile('photo')) {

            if ($team->photo && file_exists(public_path('images/team-member/' . $team->photo))) {
                unlink(public_path('/images/team-member/' . $team->photo));
            }
            $imageName = time() . '_' . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('/images/team-member/'), $imageName);

            $team->photo = '/images/team-member/'.$imageName;
        }
        $team->agent_id = $request->agent_id;
        $team->team_id = $request->team_id;
        $team->name = $request->name;
        $team->profession = $request->profession;
        $team->save();

        return redirect()->route('admin.team-members.index');
    }

    public function destroy($id)
    {
        TeamMember::find($id)->delete();
        return back();
    }

}