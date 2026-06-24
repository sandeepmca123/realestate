<?php

    use App\Http\Controllers\ProfileController;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\Admin\DashboardController;
    use App\Http\Controllers\Admin\PropertySectionController;
    use App\Http\Controllers\Admin\SpaceUseController;
    use App\Http\Controllers\Admin\PropertyController;
    use App\Http\Controllers\Admin\AgentController;
    use App\Http\Controllers\Admin\FilterController;
    use App\Http\Controllers\Admin\BuyerController;
    use App\Http\Controllers\Admin\ReportController;
    use App\Http\Controllers\Admin\CmsContentController;
    use App\Http\Controllers\Admin\AreaGuideController;
    use App\Http\Controllers\Admin\FaqController;
    use App\Http\Controllers\Admin\StaticPageController;
    use App\Http\Controllers\Admin\TeamController;
    use App\Http\Controllers\Admin\TeamMemberController;
    use App\Http\Controllers\Admin\ServiceController;
    use App\Http\Controllers\Admin\InformationController;
    use App\Http\Controllers\Admin\PropertyCategoryController;
    use App\Http\Controllers\Admin\PackageController;
    use App\Http\Controllers\Admin\OtherServicesController;

    // 1. Root Route:
    Route::get('/', function () {

        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $user = auth()->user();

        // Admin
        if ($user->role_id == 1) {
            return redirect()->route('admin.dashboard');
        }

        // Agent
        if ($user->role_id == 2) {
            return redirect()->route('agent.dashboard');
        }
        return redirect()->route('login');
    });

    Route::get('/payment/success', function (Request $request) {
        return "Payment Successful 🎉";
    });

    Route::get('/payment/cancel', function () {
        return "Payment Cancelled ❌";
    });

    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->middleware(['auth', 'verified'])->name('dashboard');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::post('/profile/avatar-update', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    });

    Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Admin Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/payments/history', [DashboardController::class, 'paymentHistory'])->name('payment.history');

        // Property Types
        Route::resource('property-sections', PropertySectionController::class);

        // Space Uses
        Route::resource('space-uses', SpaceUseController::class);
        Route::get('/get-space-uses-by-status', [SpaceUseController::class, 'getSpaceUsesByStatus']);
        Route::get('/get-space-uses-by-type', [SpaceUseController::class, 'getSpaceUsesByType']);

        // Properties
        Route::resource('properties', PropertyController::class);
        Route::get('space-uses-by-type', [PropertyController::class, 'spaceUsesByType']);
        Route::get('/get-space-uses/{id}', [PropertyController::class,'getSpaceUses']);
        Route::post('/properties/{id}/feature', [PropertyController::class, 'setFeatured']);
        Route::post('/properties/{id}/feature-remove', [PropertyController::class, 'removeFeatured']);
        Route::patch('/properties/{id}/updateStatus', [PropertyController::class, 'updateStatus'])->name('property.updateStatus');

        // Filters
        Route::resource('filters', FilterController::class);
        // property form
        // Route::get('/get-space-uses/{PropertySectionId}', [FilterController::class, 'getSpaceUses']);
        Route::get('filters-by-type-space',[FilterController::class, 'getFiltersByTypeAndSpace']);
        Route::get('/get-space-uses', [FilterController::class, 'getSpace'])->name('admin.get.space');
        
        // filter form
        // Route::get('/space-uses-filter', [FilterController::class, 'getSpaceUsesFilter']);


        // Property form
        Route::get('/admin/space-uses-by-type', [FilterController::class, 'getSpaceUses']);

        // Filter form
        Route::get('/admin/filters-by-type-space', [FilterController::class, 'getSpaceUsesFilter']);

        // Agents
        Route::resource('agents', AgentController::class);
        Route::get('filters-by-type-space', [FilterController::class, 'getFiltersByTypeAndSpace'])->name('filters.ajax');

        // Buyer
        Route::resource('buyers', BuyerController::class);
        Route::get('/properties/search',[BuyerController::class,'search'])->name('properties.search');
        Route::post('/favorite/{id}',[BuyerController::class,'saveFavorite'])->name('favorite.store');
        Route::post('/compare/add/{id}', [BuyerController::class,'addCompare'])->name('compare.add');
        Route::get('/compare', [BuyerController::class,'compare'])->name('compare.properties');

        // Report
        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
        Route::get('/property-views', [ReportController::class, 'propertyViews']) ->name('property.views');
        Route::get('/inquiries', [ReportController::class, 'inquiries'])->name('inquiries.index');
        Route::get('/inquiries/{id}', [ReportController::class, 'inquirieShow'])->name('inquiries.show');
        Route::get('/property-inquiries', [ReportController::class, 'propertyInquiries'])->name('property-inquiries.index');
        Route::get('/property-inquiries/{id}', [ReportController::class, 'propertyInquirieShow'])->name('property-inquiries.show');
        Route::get('agent-performance', [ReportController::class, 'agentPerformance'])->name('agent.performance');

        // CMS 
        Route::get('cms/{type}', [CmsContentController::class,'index'])->name('cms.index');
        Route::get('cms/{type}/create', [CmsContentController::class,'create'])->name('cms.create');
        Route::post('cms/{type}', [CmsContentController::class,'store'])->name('cms.store');
        Route::get('cms/{type}/{id}/edit', [CmsContentController::class,'edit'])->name('cms.edit');
        Route::put('cms/{type}/{id}', [CmsContentController::class,'update'])->name('cms.update');
        Route::delete('cms/{type}/{id}', [CmsContentController::class,'destroy'])->name('cms.destroy');

        // Area-Guids
        Route::resource('area-guides', \App\Http\Controllers\Admin\AreaGuideController::class);
        Route::get('area-guides/{id}/view', [AreaGuideController::class,'view'])->name('area-guides.view');

        // Faq
        Route::resource('faqs', FaqController::class);

        // Static Pages
        Route::resource('pages', StaticPageController::class)->except(['show']);

        // Team
        Route::resource('team', TeamController::class);

        // Team member
        Route::resource('team-members', TeamMemberController::class);

        // Services
        Route::resource('services', ServiceController::class);

        Route::resource('other-services', OtherServicesController::class);

        // Information
        Route::resource('information', InformationController::class);

        // Property Status
        Route::resource('property_category', PropertyCategoryController::class);
        Route::get('get-categories-by-typee', [PropertyCategoryController::class, 'getCategoriesByTypee'])->name('get-statuses-by-typee');
        Route::get('get-category-uses-by-subCat', [PropertyCategoryController::class, 'getCategoryBySubCat'])->name('get-statuses-by-type');

        // Packages
        Route::resource('packages', PackageController::class);
        Route::patch('/package/{id}/updateStatus', [PackageController::class, 'updateStatus'])->name('package.updateStatus');

    });

    Route::middleware(['auth', 'is_agent'])->prefix('agent')->name('agent.')->group(function () {
        
        // Admin Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Agent\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/packages', [\App\Http\Controllers\Agent\DashboardController::class, 'packages'])->name('packages');
        Route::post('/stripe/checkout', [\App\Http\Controllers\Agent\DashboardController::class, 'createCheckoutSession']);
        Route::get('/payment/success', [\App\Http\Controllers\Agent\DashboardController::class, 'paymentSuccess']);
        Route::get('/payments/history', [\App\Http\Controllers\Agent\DashboardController::class, 'paymentHistory'])->name('payment.history');

        Route::get('/inquiries', [\App\Http\Controllers\Agent\DashboardController::class, 'inquiries'])->name('inquiries.index');
        Route::get('/inquiries/{id}', [\App\Http\Controllers\Agent\DashboardController::class, 'inquirieShow'])->name('inquiries.show');
        Route::get('/property-inquiries', [\App\Http\Controllers\Agent\DashboardController::class, 'propertyInquiries'])->name('property-inquiries.index');
        Route::get('/property-inquiries/{id}', [\App\Http\Controllers\Agent\DashboardController::class, 'propertyInquirieShow'])->name('property-inquiries.show');
        // routes/web.php

        Route::patch('/property-inquiries/{id}/status', [\App\Http\Controllers\Agent\DashboardController::class, 'updateStatus'])
            ->name('property-inquiries.updateStatus');
        Route::patch('/inquiries/{id}/assign', [\App\Http\Controllers\Agent\DashboardController::class, 'assign'])
            ->name('property-inquiries.assign');

        // Properties
        Route::resource('properties', \App\Http\Controllers\Agent\PropertyController::class);
        Route::get('space-uses-by-type', [\App\Http\Controllers\Agent\PropertyController::class, 'spaceUsesByType']);
        Route::get('/get-space-uses/{id}', [\App\Http\Controllers\Agent\PropertyController::class,'getSpaceUses']);
        Route::post('/properties/{id}/feature', [\App\Http\Controllers\Agent\PropertyController::class, 'setFeatured']);
        Route::post('/properties/{id}/feature-remove', [\App\Http\Controllers\Agent\PropertyController::class, 'removeFeatured']);
        Route::patch('/properties/{id}/updateStatus', [PropertyController::class, 'updateStatus'])->name('property.updateStatus');
        Route::post('/stripe/checkout-feature', [\App\Http\Controllers\Agent\PropertyController::class, 'createCheckoutFeature']);
        Route::get('/feature-payment/success', [\App\Http\Controllers\Agent\PropertyController::class, 'paymentSuccess']);

        // Agents
        Route::resource('agents', \App\Http\Controllers\Agent\AgentController::class);

        Route::get('/profile', [\App\Http\Controllers\Agent\AgentProfileController::class, 'edit'])->name('profile.edit');

        Route::post('/profile', [\App\Http\Controllers\Agent\AgentProfileController::class, 'update'])->name('profile.update');

        // Team
        Route::resource('team', \App\Http\Controllers\Agent\TeamController::class);

        // Team member
        Route::resource('team-members', \App\Http\Controllers\Agent\TeamMemberController::class);

        
        Route::get('get-categories-by-typee', [PropertyCategoryController::class, 'getCategoriesByTypee'])->name('get-statuses-by-typee');
        Route::get('get-category-uses-by-subCat', [PropertyCategoryController::class, 'getCategoryBySubCat'])->name('get-statuses-by-type');
    });

    Route::get('/admin/get-categories', [FilterController::class, 'getCategories']);
    Route::get('/admin/get-subcategories', [FilterController::class, 'getSubCategories']);
    Route::get('/admin/filters-by-type/{PropertySection}', [FilterController::class, 'getByPropertySection']);
    Route::get('/admin/get-space-uses',[FilterController::class,'getSpaceUses']);

require __DIR__.'/auth.php';
