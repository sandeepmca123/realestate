<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertySection;
use App\Models\PropertyCategory;
use App\Models\Agent;
use App\Models\Filter;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Package;
use App\Models\AgentPackage;
use App\Models\Inquiry;
use App\Models\VisitRequest;
use Stripe\Stripe;
use Carbon\Carbon;
use Stripe\Checkout\Session;
use Illuminate\Http\Request;
use App\Models\PropertyView;

class DashboardController extends Controller
{
    public function index()
    {
        $agentId = auth()->user()->_id;
        
        $totalProperties = Property::where("agent_id", $agentId)->count();
        $totalTeams = Team::where("user_id", $agentId)->count();
        $totalInquiries = VisitRequest::with('property')
            ->whereHas('property', function ($q) use ($agentId) {
                $q->where('agent_id', $agentId);
            })->count();

        $activeSubscription = AgentPackage::where('agent_id', $agentId)
            ->where('status', 'active')
            // ->whereDate('expires_at', '>=', now())
            ->latest()
            ->first();


        // Week
        $start = Carbon::now()->startOfWeek(Carbon::SUNDAY);
        $end = Carbon::now()->endOfWeek(Carbon::SATURDAY);

        $labels = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];

        $viewsData = array_fill(0, 7, 0);
        $inquiriesData = array_fill(0, 7, 0);

       
        // Property Views 
       
        $views = PropertyView::whereBetween('created_at', [$start, $end])->with('property')
                    ->whereHas('property', function ($q) use ($agentId) {
                        $q->where('agent_id', $agentId);
                    })->get();

        foreach ($views as $view) {
            if ($view->created_at) {
                $dayIndex = Carbon::parse($view->created_at)->dayOfWeek;
                $viewsData[$dayIndex]++;
            }
        }

       
        //  Inquiries
      
        $inquiries = VisitRequest::with('property')
            ->whereHas('property', function ($q) use ($agentId) {
                $q->where('agent_id', $agentId);
            })->get();

        foreach ($inquiries as $inq) {
            if ($inq->created_at) {
                $dayIndex = Carbon::parse($inq->created_at)->dayOfWeek;
                $inquiriesData[$dayIndex]++;
            }
        }

        return view('agent.dashboard', compact(
            'totalProperties',
            'totalTeams',
            'totalInquiries',
            'activeSubscription',
            'labels',
            'viewsData',
            'inquiriesData',
        ));
    }

    public function inquiries()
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
        
        return view('agent.inquiries.inquiries', compact('inquiries'));
    }

    public function inquirieShow($id)
    {
        $inquiry = Inquiry::with('property')->find($id);

        return view('agent.inquiries.show', compact('inquiry'));
    }

    public function propertyInquiries(Request $request)
    {
        $agentId = auth()->user()->_id;

        $teamMembers = TeamMember::where('agent_id', $agentId)->get();

        $search = $request->search;

        $inquiries = VisitRequest::with('property')
            ->whereHas('property', function ($q) use ($agentId) {
                $q->where('agent_id', $agentId);
            })

            // 🔍 SEARCH FILTER
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('property', function ($p) use ($search) {
                        $p->where('title', 'like', "%{$search}%");
                    });
                });
            })->latest()
            ->paginate(10)
            ->withQueryString();

        return view('agent.inquiries.property', compact('inquiries', 'teamMembers'));
    }

    public function propertyInquirieShow($id)
    {
        $inquiry = VisitRequest::with('property')->find($id);
        $teamMembers = TeamMember::where('agent_id', auth()->user()->_id)->get();
        return view('agent.inquiries.showProperty', compact('inquiry', 'teamMembers'));
    }

    public function assign(Request $request, $id)
    {
        $inquiry = VisitRequest::findOrFail($id);
        $inquiry->assigned_to = $request->assigned_to;
        $inquiry->save();

        return back()->with('success', 'Inquiry assigned successfully!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required'
        ]);

        $inquiry = VisitRequest::findOrFail($id);

        $inquiry->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status updated successfully');
    }

    public function packages()
    {
        $packages = Package::all();
        return view('agent.agentPackage', compact('packages'));
    }

    public function createCheckoutSession(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

        $package = Package::findOrFail($request->package_id);

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'INR',
                    'product_data' => [
                        'name' => $package->name,
                    ],
                    'unit_amount' => $package->price * 100, // cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',

            'success_url' => url('/agent/payment/success?session_id={CHECKOUT_SESSION_ID}'),
            'cancel_url' => url('/payment/cancel'),

            'metadata' => [
                'package_id' => $package->id,
                'user_id' => auth()->id(),
            ],
        ]);

        return response()->json([
            'id' => $session->id,
            'url' => $session->url
        ]);
    }

    public function paymentSuccess(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

        try {

            $session = Session::retrieve($request->session_id);

            if ($session->payment_status == 'paid') {

                $packageId = $session->metadata->package_id;

                $package = Package::find($packageId);

                AgentPackage::create([
                    'agent_id' => auth()->id(),
                    'package_id' => $package->_id,
                    'total_listings' => $package->listing_limit,
                    'used_listings' => 0,
                    'payment_method' => 'stripe',
                    'payment_id' => $session->payment_intent,
                    'order_id' => $session->id,
                    'amount' => $package->price,
                    'currency' => 'INR',
                    'status' => 'active',
                    'starts_at' => now(),
                    'expires_at' => now()->addDays((int) $package->duration_days),
                ]);

                return redirect()->route('agent.dashboard')
                    ->with('success', 'Package activated successfully');

            }

            return redirect()->back()->with('error', 'Payment not completed');

        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }

    public function paymentHistory()
    {
        $payments = AgentPackage::where('agent_id', auth()->id())->latest()->get();
        return view('agent.payments.history', compact('payments'));
    }
}