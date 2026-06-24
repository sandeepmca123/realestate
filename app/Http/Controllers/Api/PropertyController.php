<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\PropertySection;
use App\Models\PropertyCategory;
use App\Models\PropertyView;
use App\Models\Faq;
use App\Models\SpaceUse;
use App\Models\Filter;
use App\Models\CmsContent;
use App\Models\Team;
use App\Models\User;
use App\Models\Service;
use App\Models\OtherService;
use App\Models\Information;
use App\Models\SearchDataFilter;
use App\Models\Inquiry;
use App\Models\VisitRequest;
use Carbon\Carbon;
use App\Mail\VisitRequestMail;
use App\Mail\ContactInquiryMail;
use Illuminate\Support\Facades\Mail;

class PropertyController extends Controller
{
    private function distance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a =
            sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) *
            cos(deg2rad($lat2)) *
            sin($dLon / 2) *
            sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    // Property List
    public function index(Request $request)
    {
        if ($request->filled('location') && $request->filled('property_type_id')) 
        {
            $userId = null;

            if ($request->filled('customer_email')) {
                $user = User::where('email', $request->customer_email)->first();
                $userId = $user?->id;
            }

            $record = SearchDataFilter::firstOrCreate(
                [
                    'user_id' => $userId,
                    'location' => strtolower(trim($request->location)),
                    'property_type_id' => $request->property_type_id,
                ],
                [
                    'searchCount' => 0,
                ]
            );

            $record->increment('searchCount');
        }

        $query = Property::with(['propertyType', 'agent', 'filterValues.filter'])->whereIn('status', ['active', 'pending']);
    
        // if ($request->filled('location')) {

        //     $search = strtolower(trim($request->location));

        //     $query->whereRaw([
        //         'location' => [
        //             '$regex' => $search,
        //             '$options' => 'i'
        //         ]
        //     ]);
        // }

        if ($request->filled('latitude') && $request->filled('longitude'))
        {

            $searchLat = (float)$request->latitude;
            $searchLng = (float)$request->longitude;

            $properties = $query->get();

            $properties = $properties->filter(function ($property) use ($searchLat, $searchLng) {

                if (!$property->latitude || !$property->longitude) {
                    return false;
                }

                $distance = $this->distance(
                    $searchLat,
                    $searchLng,
                    (float)$property->latitude,
                    (float)$property->longitude
                );

                return $distance <= 50; // 50 KM radius
            });

            return response()->json($properties->values());
        }
        
        if ($request->filled('type')) {
            $query->where('property_section_id', $request->type);
        }
        
        if ($request->filled('space_use')) {
            $query->where('property_cat_id', $request->space_use);
        }
    
        if ($request->filled('space_use_id')) {
            $spaceUses = explode(',', $request->space_use_id);
            $spaceUses = array_filter($spaceUses);

            $query->where(function ($q) use ($spaceUses) {
                foreach ($spaceUses as $id) {
                    $q->orWhere('space_use_id', 'like', '%"' . $id . '"%');
                }
            });
        }
        
        if ($request->filled('min_price') || $request->filled('max_price')) {

            $priceColumn = 'monthly_rent';

            if (
                $request->type_name === 'For Sale' ||
                $request->type_name === 'Sale'
            ) {
                $priceColumn = 'sale_price';
            }

            if ($request->filled('min_price')) {
                $query->where($priceColumn, '>=', (float) $request->min_price);
            }

            if ($request->filled('max_price')) {
                $query->where($priceColumn, '<=', (float) $request->max_price);
            }
        }
    
        // Rent
        if ($request->filled('min_rent') || $request->filled('max_rent')) {
            $query->whereHas('filterValues.filter', function ($q) use ($request) {

                $q->where('name', 'Min Rent');
            })->whereHas('filterValues', function ($q) use ($request) {

                if ($request->filled('min_rent')) {
                    $q->where('value', '>=', (int)$request->min_rent);
                }
            });
            $query->whereHas('filterValues.filter', function ($q) use ($request) {

                $q->where('name', 'Max Rent');
            })->whereHas('filterValues', function ($q) use ($request) {

                if ($request->filled('max_rent')) {
                    $q->where('value', '<=', (int)$request->max_rent);
                }
            });
        }
       
        if ($request->filled('land_size_min') || $request->filled('land_size_max')) {
            if ($request->filled('land_size_min') && $request->filled('land_size_max')) {

                $query->where('land_size', '>=', (int)$request->land_size_min)
                      ->where('land_size', '<=', (int)$request->land_size_max);
            } elseif ($request->filled('land_size_min')) {

                $query->where('land_size', '>=', (int)$request->land_size_min);
            } elseif ($request->filled('land_size_max')) {

                $query->where('land_size', '<=', (int)$request->land_size_max);
            }
        }

        if ($request->filled('cap_rate_min') || $request->filled('cap_rate_max')) {
            if ($request->filled('cap_rate_min') && $request->filled('cap_rate_max')) {

                $query->where('cap_rate', '>=', (int)$request->cap_rate_min)
                      ->where('cap_rate', '<=', (int)$request->cap_rate_max);
            } elseif ($request->filled('cap_rate_min')) {

                $query->where('cap_rate', '>=', (int)$request->cap_rate_min);
            } elseif ($request->filled('cap_rate_max')) {

                $query->where('cap_rate', '<=', (int)$request->cap_rate_max);
            }
        }

        if ($request->filled('building_min_size') || $request->filled('building_max_size')) {
            if ($request->filled('building_min_size') && $request->filled('building_max_size')) {

                $query->where('building_size', '>=', (int)$request->building_min_size)
                      ->where('building_size', '<=', (int)$request->building_max_size);
            } elseif ($request->filled('building_min_size')) {

                $query->where('building_size', '>=', (int)$request->building_min_size);
            } elseif ($request->filled('building_max_size')) {

                $query->where('building_size', '<=', (int)$request->building_max_size);
            }
        }
        
        if ($request->filled('year_built_min') || $request->filled('year_built_max')) {
            if ($request->filled('year_built_min') && $request->filled('year_built_max')) {
                
                $query->where('year_built', '>=', (int)$request->year_built_min)
                      ->where('year_built', '<=', (int)$request->year_built_max);
            } elseif ($request->filled('year_built_min')) {
                
                $query->where('year_built', '>=', (int)$request->year_built_min);
            } elseif ($request->filled('year_built_max')) {
                
                $query->where('year_built', '<=', (int)$request->year_built_max);
            }
        }
    
        if ($request->filled('total_space_available')) {
            $query->where('total_space_available', '>=', (float)$request->total_space_available);
        }
    
        if ($request->filled('parking_available')) {
            $query->where('parking_available', (int) $request->parking_available);
        }

        if ($request->filled('space_amenities')) {
            $query->where('space_amenities', 'regex', new \MongoDB\BSON\Regex($request->space_amenities, 'i'));
        }


        $properties = $query->latest()->get()->map(function ($property) {

            $filters = [];
            foreach ($property->filterValues as $fv) {
                if ($fv->filter) {
                    $filters[$fv->filter->name] = $fv->values;
                }
            }
            $data = $property->toArray();
            $data['filters'] = $filters;    
            
            return $data;
        });

        return response()->json($properties);
    }

    public function show($id)
    {
        $property = Property::with(['propertyType', 'agent'])->find($id);

        if (!$property) {
            return response()->json([
                'status' => false,
                'message' => 'Property not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $property
        ]);
    }

    public function faqs()
    {
        $faqs = Faq::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $faqs
        ]);
    }

    public function propertyTypes()
    {
        $types = PropertySection::all();           

        return response()->json([
            'status' => true,
            'data' => $types
        ]);
    }

    public function spaceUses(Request $request)
    {
        $spaceUses = PropertyCategory::whereIn('section_id', [(string)$request->type_id])->get();

        return response()->json([
            'status' => true,
            'data' => $spaceUses
        ]);
    }
    
    public function locations()
    {
        $locations = Property::whereNotNull('location')->where('location', '!=', '')->get(['location'])->map(function ($item) {
            return $item->location;
        })->unique()->values();
    
        return response()->json([
            'data' => $locations
        ]);
    }

    public function additionalFilters(Request $request)
    {
        $spaceUses = explode(',', $request->space_use_id);
        $filters = Filter::where('property_type_id', $request->type_id)->whereIn('space_use', $spaceUses)->get();
    
        return response()->json([
            'status' => true,
            'data' => $filters
        ]);
    }

    // Basic Feilds of Property
    public function getPropertyColumns()
    {
        $columns = [
            "building_size_min" => "Building Size Min",
            "building_size_max" => "Building Size Max",
            "land_size_min" => "Land Size Min",
            "land_size_max" => "Land Size Max",
            "year_built_min" => "Year Built Min",
            "year_built_max" => "Year Built Max",
            "cap_rate_min" => "Cap Min Rate",
            "cap_rate_max" => "Cap Max Rate",
            "parking_available" => [
                "label" => "Parking Available",
                "type" => "radio",
                "options" => [
                    ["label" => "Available", "value" => "1"],
                    ["label" => "Not Available", "value" => "0"],
                ],
            ],
        ];

        return response()->json([
            "status" => true,
            "data" => $columns
        ]);
    }

    // Blog
    public function blogs()
    {
        $blogs = CmsContent::all();

        return response()->json([
            'status' => true,
            'data' => $blogs
        ]);
    }

    public function blogDetail($slug)
    {
        $blog = CmsContent::where('slug', $slug)->first();

        if (!$blog) {
            return response()->json([
                'status' => false,
                'message' => 'Blog not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $blog
        ]);
    }

    public function Team()
    {
        $team = Team::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $team
        ]);
    }

    public function services()
    {
        try {
            $services = Service::all();
            $grouped = $services->groupBy('section');
         
            return response()->json([
                'status' => true,
                // 'data' => $services
                'data' => $grouped
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function moreservices()
    {
        try {
            $services = OtherService::all();
            return response()->json([
                'status' => true,
                'data' => $services
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ]);
        }
    }

    // MANGEMENT
    public function information()
    {
        $offices = Information::latest()->get()->map(function ($office) {

            return [
                '_id' => $office->id,
                'title' => $office->title,
                'address' => $office->address,
                'phone' => $office->phone,
                'email' => $office->email,
                'location_type' => $office->location_type,
                'location' => $office->location,
                'short_description' => $office->short_description,
                'social_links' => $office->social_links,
                'icons' => collect($office->icons)->map(function ($path) {
                    return asset('public/'.$path);
                }),
                'images' => collect($office->images)->map(function ($img) {
                    return asset('public/'.$img);
                }),
                'created_at' => $office->created_at,
            ];
        });

        return response()->json($offices);
    }

    public function featuredProperty()
    {
        $today = Carbon::today()->toDateString();
        $properties = Property::where('featured_until', 'exists', true)->whereNotNull('featured_until')->where('featured_until', '>=', $today)
            ->with(['propertyType'])->latest()->paginate(4);

        return response()->json($properties);
    }

    public function searchDataFilter(Request $request)
    {
        $data = $request->all();
        
    }

    public function soldProperties()
    {
        $properties = Property::with('propertyType')->where('status', 'sold')->latest()->paginate(8);
        return response()->json($properties);
    }

    public function removeFeatured()
    {
        $currentDate = Carbon::today()->toDateString();

        Property::where('featured_until', '<', $currentDate)->update([
            'featured_until' => null
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function saveInquiry(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'location' => 'nullable',
            'property_type_id' => 'required',
            'budget' => 'required',
            'inquiry_type' => 'required',
            'message' => 'required',
        ]);
        $validated['type'] = 1;

        $i = Inquiry::create($validated);

        $i->load('property');

        if($i){
            Mail::to('shagun@dightinfotech.com')->send(
                new ContactInquiryMail($i)
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Inquiry submitted successfully'
        ]);
    }

    public function visitRequest(Request $request)
    {
        $request->validate([
            'property_id'   => 'required|exists:properties,id',
            'inquiry_type'  => 'required|string',
            'date'          => 'nullable|date',
            'name'          => 'required|string',
            'email'         => 'required|email',
            'phone'         => 'required|string',
            'message'       => 'nullable|string',
            'is_military'   => 'nullable|boolean',
        ]);

        $property = Property::with('propertyType')
            ->findOrFail($request->property_id);

        $visit = VisitRequest::create([
            'property_id'   => $request->property_id,
            'inquiry_type'  => $request->inquiry_type,
            'date'          => $request->date,
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'message'       => $request->message,
            'is_military'   => $request->is_military ?? false,
            'status'        => 'new',
        ]);

        // attach relation for mail
        $visit->property = $property;

        try {
            Mail::to('shagun@dightinfotech.com')
                ->send(new VisitRequestMail($visit));
        } catch (\Exception $e) {
            \Log::error('Mail error: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Inquiry submitted successfully',
            'data' => $visit
        ]);
    }

    public function agentProfile($id)
    {
        $property = User::with('agentDetail', 'properties', 'teams', 'teams.teamMembers')->findOrFail($id);

        return response()->json([
            'data' => $property
        ]);
    }

    public function trackPropertyView(Request $request)
    {
        $request->validate([
            'property_id' => 'required',
        ]);

        $customer = null;
        $customerId = null;

        if ($request->email) {
            $customer = User::where('email', $request->email)->first();
            $customerId = $customer?->id;
        }

        if($customerId){
            $query = PropertyView::where('property_id', $request->property_id);

            if ($customerId) {
                $query->where('customer_id', $customerId);
            } else {
                $query->where('email', $request->email ?? null)
                    ->where('ip_address', $request->ip());
            }

            $record = $query->first();

            if ($record) {
                $record->increment('visit_count');
                $record->update([
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'phone' => $customer->phone,
                    'last_viewed_at' => now(),
                ]);
            } else {
                PropertyView::create([
                    'property_id' => $request->property_id,
                    'customer_id' => $customerId,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'phone' => $customer->phone,
                    'visit_count' => 1,
                    'ip_address' => $request->ip(),
                    'last_viewed_at' => now(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Property view tracked'
            ]);
        }else{
            return response()->json([
                'success' => true,
                'message' => 'Customer id not found'
            ]);
        }
    }
}
