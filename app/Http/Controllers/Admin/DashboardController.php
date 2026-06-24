<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Package;
use App\Models\Property;
use App\Models\PropertySection;
use App\Models\PropertyCategory;
use App\Models\Agent;
use App\Models\Filter;
use App\Models\User;
use App\Models\AgentPackage;

class DashboardController extends Controller
{
    public function index()
    {
        
        $totalProperties = Property::count();
        $totalPropertyTypes = PropertySection::count() ?? 0;
        $totalSpaceUses = PropertyCategory::count() ?? 0;
        $totalAgents = \App\Models\User::where('role_id', 2)->count();
        $totalbuyers = \App\Models\User::where('role_id', 3)->count();
        $totalFilters = Filter::count();
        $packages = Package::all();

        return view('admin.dashboard', compact(
            'totalProperties',
            'totalPropertyTypes',
            'totalSpaceUses',
            'totalAgents',
            'totalFilters',
            'totalbuyers',
            'packages',
        ));
    }

    public function paymentHistory()
    {
        $payments = AgentPackage::with('agent')->latest()->get();
        return view('admin.payments.history', compact('payments'));
    }
}