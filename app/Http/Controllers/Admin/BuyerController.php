<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Favorite;
use App\Models\Inquiry;

class BuyerController extends Controller
{

    // Buyers List
    public function index()
    {
        $buyers = User::where('role_id', 3)->latest()->get();

        return view('admin.buyers.index', compact('buyers'));
    }

    // Delete Buyer
    public function destroy($id)
    {
        $buyer = User::findOrFail($id);
        $buyer->delete();

        return redirect()->back()->with('success','Buyer Deleted Successfully');
    }
   

    public function search(Request $request)
    {

    $query = Property::query();

    if($request->property_type){
    $query->where('property_type_id',$request->property_type);
    }

    if($request->space_use){
    $query->where('space_use_id',$request->space_use);
    }

    if($request->min_price){
    $query->where('price','>=',$request->min_price);
    }

    if($request->max_price){
    $query->where('price','<=',$request->max_price);
    }

    $properties = $query->get();

    return view('buyer.search',compact('properties'));

    }

    //  Favorite  
    public function saveFavorite($id)
    {
    Favorite::create([
    'user_id'=>auth()->id(),
    'property_id'=>$id
    ]);

    return back()->with('success','Property added to favorites');

    }

    // compare
    public function addCompare($id)
    {
        $compare = session()->get('compare', []);

        if(!in_array($id,$compare)){
            $compare[] = $id;
        }

        session()->put('compare',$compare);

        return back();
    }

    public function compare()
    {
        $ids = session()->get('compare',[]);

        $properties = \App\Models\Property::whereIn('_id',$ids)->get();

        return view('buyer.compare',compact('properties'));
    }

    
    public function storeInquiry(Request $request)
    {
        $property = Property::find($request->property_id);
    
        Inquiry::create([
            'property_id' => $property->id,
            'agent_id' => $property->agent_id, 
            'user_id' => auth()->id() ?? null, 
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'created_at' => now(),
        ]);
    
        return back()->with('success', 'Inquiry submitted successfully!');
    }
}