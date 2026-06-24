<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyView;
use App\Models\Inquiry;
use App\Models\VisitRequest;
use App\Models\Property;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    //  Dashboard Reports
    public function index()
    {
        // Week
        $start = Carbon::now()->startOfWeek(Carbon::SUNDAY);
        $end = Carbon::now()->endOfWeek(Carbon::SATURDAY);

        $labels = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];

        $viewsData = array_fill(0, 7, 0);
        $inquiriesData = array_fill(0, 7, 0);
       
        // Property Views 
        $views = PropertyView::whereBetween('created_at', [$start, $end])->get();
        foreach ($views as $view) {
            if ($view->created_at) {
                $dayIndex = Carbon::parse($view->created_at)->dayOfWeek;
                $viewsData[$dayIndex]++;
            }
        }
       
        //  Inquiries
        $inquiries = VisitRequest::with('property')->get();
        foreach ($inquiries as $inq) {
            if ($inq->created_at) {
                $dayIndex = Carbon::parse($inq->created_at)->dayOfWeek;
                $inquiriesData[$dayIndex]++;
            }
        }
        
        //  Agent Performance  
        $agents = User::where('role_id', 2)->get();

        $agentNames = [];
        $agentViews = [];
        $agentInquiries = [];
        $agentProperties = [];

        foreach ($agents as $agent) {

            $agentNames[] = $agent->name;
            $properties = Property::where('agent_id', $agent->id)->get();
            $propertyIds = $properties->pluck('id');

            // Counts
            $viewsCount = PropertyView::whereIn('property_id', $propertyIds)->count();
            $inquiriesCount = VisitRequest::whereIn('property_id', $propertyIds)->count();

            $agentViews[] = $viewsCount;
            $agentInquiries[] = $inquiriesCount;
            $agentProperties[] = count($properties);
        }

        //  Dashboard
        $totalViews = PropertyView::count();
        $totalInquiries = VisitRequest::count();
        $totalProperties = Property::count();
        $totalAgents = User::where('role','agent')->count();

        return view('admin.reports.index', compact(
            'labels',
            'viewsData',
            'inquiriesData',
            'agentNames',
            'agentViews',
            'agentInquiries',
            'agentProperties',
            'totalViews',
            'totalInquiries',
            'totalProperties',
            'totalAgents'
        ));
    }

    //  Property Views Table
    public function propertyViews()
    {
        $views = PropertyView::with('property', 'customer')->latest()->get();

        return view('admin.reports.property_views', compact('views'));
    }

    // Inquiries Table
    public function inquiries(Request $request)
    {
        $query = Inquiry::with('property');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                ->orWhere('last_name', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%")
                ->orWhere('phone', 'like', "%$search%")
                ->orWhere('budget', 'like', "%$search%")
                ->orWhereHas('property', function ($p) use ($search) {
                    $p->where('name', 'like', "%$search%");
                });
            });
        }
        $inquiries = $query->latest()->paginate(10);

        return view('admin.inquiries.inquiries', compact('inquiries'));
    }

    public function inquirieShow($id)
    {
        $inquiry = Inquiry::with('property')->find($id);

        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function propertyInquiries(Request $request)
    {
        $query = VisitRequest::with('property', 'property.agent', 'property.propertyType')->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");

                $q->orWhereHas('property', function ($property) use ($search) {
                    $property->where('title', 'like', "%{$search}%");
                });

                $q->orWhereHas('property.agent', function ($agent) use ($search) {
                    $agent->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            });
        }

        if ($request->inquiry_type) {
            $query->where('inquiry_type', $request->inquiry_type);
        }

        $inquiries = $query->paginate(10);

        return view('admin.inquiries.property', compact('inquiries'));
    }

    public function propertyInquirieShow($id)
    {
        $inquiry = VisitRequest::with('property', 'property.agent')->find($id);
        return view('admin.inquiries.showProperty', compact('inquiry'));
    }

    public function agentPerformance()
    {
        
        $agents = User::where('role_id', 2)->get(); 
        $report = [];

        foreach ($agents as $agent) {
            $totalProperties = Property::where('agent_id', $agent->id)->count();
            $totalInquiries = VisitRequest::with('property')
                                ->whereHas('property', function ($q) use ($agent) {
                                    $q->where('agent_id', $agent->id);
                                })->count();
            $totalViews = PropertyView::with('property')
                            ->whereHas('property', function ($q) use ($agent) {
                                $q->where('agent_id', $agent->id);
                            })->count();

            $report[] = [
                'agent_name' => $agent->name,
                'total_properties' => $totalProperties,
                'total_inquiries' => $totalInquiries,
                'total_views' => $totalViews,
            ];
        }

        return view('admin.reports.agent_performance', compact('report'));
    }
}
