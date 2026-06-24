<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Leaflet CSS -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="flex min-h-screen" x-data="{ sidebarOpen: false }">
            <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 w-64 bg-black text-white transform transition-transform duration-300 sm:translate-x-0 z-50 overflow-y-auto h-screen">

                @if(auth()->user()->role_id == 1)
                <div class="p-5 text-xl font-bold border-b border-gray-700">
                    Admin Panel
                </div>

                <nav class="p-4 space-y-2">

                    <!-- Property Type-->
                        <!-- Dashboard -->
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-900 font-bold' : '' }}">
                            Dashboard
                        </a>

                        <div x-data="{ open: {{ request()->routeIs('admin.property-sections.*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Property Sections</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.property-sections.index') }}" class="block p-2 text-xs hover:text-gray-300">All Section</a>
                                <a href="{{ route('admin.property-sections.create') }}" class="block p-2 text-xs hover:text-gray-300">Add New Section</a>
                            </div>
                        </div>

                        <!-- Property Status -->
                        <div x-data="{ open: {{ request()->routeIs('admin.property_category.*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Property Category</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.property_category.index') }}" class="block p-2 text-xs hover:text-gray-300 {{ request()->routeIs('admin.property-status.index') ? 'text-white font-bold' : '' }}">
                                    All Categories
                                </a>
                                <a href="{{ route('admin.property_category.create') }}" class="block p-2 text-xs hover:text-gray-300 {{ request()->routeIs('admin.property-status.create') ? 'text-white font-bold' : '' }}">
                                    Add New Category
                                </a>
                            </div>
                        </div>

                        <!-- Space Uses -->
                        {{-- <div x-data="{ open: {{ request()->routeIs('admin.space-uses.*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Space Uses</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.space-uses.index') }}" class="block p-2 text-xs hover:text-gray-300">All Space Uses</a>
                                <a href="{{ route('admin.space-uses.create') }}" class="block p-2 text-xs hover:text-gray-300">Add Space Use</a>
                            </div>
                        </div> --}}

                        <!-- Filters -->
                        <div x-data="{ open: {{ request()->routeIs('admin.filters.*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Filters</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.filters.index') }}" class="block p-2 text-xs hover:text-gray-300">All Filters</a>
                                <a href="{{ route('admin.filters.create') }}" class="block p-2 text-xs hover:text-gray-300">Add Filter</a>
                            </div>
                        </div>

                        <!-- Properties -->
                        <div x-data="{ open: {{ request()->routeIs('admin.properties.*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Properties</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.properties.index') }}" class="block p-2 text-xs hover:text-gray-300">All Properties</a>
                                <a href="{{ route('admin.properties.create') }}" class="block p-2 text-xs hover:text-gray-300">Add Property</a>
                            </div>
                        </div>

                        <!-- packages -->
                        <div x-data="{ open: {{ request()->routeIs('admin.packages.*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Packages</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.packages.index') }}" class="block p-2 text-xs hover:text-gray-300">All Packages</a>
                                <a href="{{ route('admin.packages.create') }}" class="block p-2 text-xs hover:text-gray-300">Add Package</a>
                            </div>
                        </div>

                        <!-- Agents -->
                        <div x-data="{ open: {{ request()->routeIs('admin.agents.*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Agents</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.agents.index') }}" class="block p-2 text-xs hover:text-gray-300">All Agents</a>
                                <a href="{{ route('admin.agents.create') }}" class="block p-2 text-xs hover:text-gray-300">Add Agent</a>
                            </div>
                        </div>

                        <div x-data="{ open: {{ request()->routeIs('admin.team.*') ? 'true' : 'false' }} || {{ request()->routeIs('admin.team-members.*') ? 'true' : 'false' }}}">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Teams & Team Members</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.team.index') }}" class="block p-2 text-xs hover:text-gray-300">All Teams</a>
                                <a href="{{ route('admin.team.create') }}" class="block p-2 text-xs hover:text-gray-300">Add Team</a>
                                <a href="{{ route('admin.team-members.index') }}" class="block p-2 text-xs hover:text-gray-300">All Team-Members</a>
                                <a href="{{ route('admin.team-members.create') }}" class="block p-2 text-xs hover:text-gray-300">Add Team-Member</a>
                            </div>
                        </div>

                        <div x-data="{ open: {{ request()->routeIs('admin.payments.*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Payments</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.payment.history') }}" class="block p-2 text-xs hover:text-gray-300">Agent Payments</a>
                            </div>
                        </div>

                        <!-- Users -->
                        <div x-data="{ open: {{ request()->routeIs('admin.buyers*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Buyers</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.buyers.index') }}" class="block p-2 text-xs hover:text-gray-300">All Buyers</a>
                            </div>
                        </div>

                        <!-- Management -->
                        <div x-data="{ open: {{ request()->routeIs('admin.services.*') ? 'true' : 'false' }} || {{ request()->routeIs('admin.inquiries.*') ? 'true' : 'false' }} || {{ request()->routeIs('admin.property-inquiries.*') ? 'true' : 'false' }} || {{ request()->routeIs('admin.information.*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Management</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.property-inquiries.index') }}" class="block p-2 text-xs hover:text-gray-300">Property Visits</a>
                                <a href="{{ route('admin.inquiries.index') }}" class="block p-2 text-xs hover:text-gray-300">Contact Inquiries</a>
                                <a href="{{ route('admin.other-services.index') }}" class="block p-2 text-xs hover:text-gray-300">Services</a>
                                <a href="{{ route('admin.services.index') }}" class="block p-2 text-xs hover:text-gray-300">Additional Services</a>
                                <a href="{{ route('admin.information.index') }}" class="block p-2 text-xs hover:text-gray-300">Information</a>
                            </div>
                        </div>

                        <!-- CMS -->
                        <div x-data="{ open: {{ request()->routeIs('admin.cms*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">CMS</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.cms.index', 'blog') }}" class="block p-2 text-xs hover:text-gray-300">Blog</a>
                                <a href="{{ route('admin.cms.index', ['type' => 'market_news']) }}" class="block p-2 text-xs hover:text-gray-300">Market News</a>
                                <a href="{{ route('admin.area-guides.index') }}" class="block p-2 text-xs hover:text-gray-300">Area Guides</a>
                                <a href="{{ route('admin.faqs.index') }}" class="block p-2 text-xs hover:text-gray-300">FAQ Section</a>
                                <a href="{{ route('admin.pages.index') }}" class="block p-2 text-xs hover:text-gray-300">Static Pages</a>
                            </div>
                        </div>

                        <!-- Reports -->
                        <div x-data="{ open: {{ request()->routeIs('admin.reports*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Reports</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('admin.reports') }}" class="block p-2 text-xs hover:text-gray-300">Dashboard</a>
                                <a href="{{ route('admin.property.views') }}" class="block p-2 text-xs hover:text-gray-300">Property Views</a>
                                <a href="{{ route('admin.agent.performance') }}" class="block p-2 text-xs hover:text-gray-300">Agent Performance</a>
                            </div>
                        </div>
                    </nav>
                    @endif
                    @if(auth()->user()->role_id == 2)
                        <div class="p-5 text-xl font-bold border-b border-gray-700">
                            Agent Workspace
                        </div>

                        <nav class="p-4 space-y-2">
                        @php
                            $package = \App\Models\AgentPackage::where('agent_id', auth()->id())->where('status', 'active')->first();
                            $hitUrl = request()->routeIs('agent.properties.*') || request()->routeIs('agent.team.*');
                        @endphp

                        <!-- Dashboard -->
                        <a href="{{ route('agent.dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('agent.dashboard') ? 'bg-gray-900 font-bold' : '' }}">
                            Dashboard
                        </a>
                        
                        <div x-data="{ open: {{ request()->routeIs('agent.team.*') ? 'true' : 'false' }} || {{ request()->routeIs('agent.team-members.*') ? 'true' : 'false' }}}">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Teams & Team Members</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('agent.team.index') }}" class="block p-2 text-xs hover:text-gray-300">All Teams</a>
                                @if($package)
                                <a href="{{ route('agent.team.create') }}" class="block p-2 text-xs hover:text-gray-300">Add Team</a>
                                @endif
                                <a href="{{ route('agent.team-members.index') }}" class="block p-2 text-xs hover:text-gray-300">All Team-Members</a>
                                @if($package)
                                <a href="{{ route('agent.team-members.create') }}" class="block p-2 text-xs hover:text-gray-300">Add Team-Member</a>
                                @endif
                            </div>
                        </div>
                        <div x-data="{ open: {{ request()->routeIs('agent.properties.*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Properties</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('agent.properties.index') }}" class="block p-2 text-xs hover:text-gray-300">All Properties</a>
                                @if($package)
                                <a href="{{ route('agent.properties.create') }}" class="block p-2 text-xs hover:text-gray-300">Add Property</a>
                                @endif
                            </div>
                        </div>

                        <!-- Management -->
                        <div x-data="{ open: {{ request()->routeIs('agent.inquiries.*') ? 'true' : 'false' }} || {{ request()->routeIs('agent.property-inquiries.*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Management</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('agent.property-inquiries.index') }}" class="block p-2 text-xs hover:text-gray-300">Property Inquiries</a>
                                {{-- <a href="{{ route('agent.inquiries.index') }}" class="block p-2 text-xs hover:text-gray-300">Inquiries</a> --}}
                            </div>
                        </div>

                        <div x-data="{ open: {{ request()->routeIs('agent.payments.*') ? 'true' : 'false' }} }">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-800 transition">
                                <span class="text-sm font-medium">Payments</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-gray-700 ml-3">
                                <a href="{{ route('agent.payment.history') }}" class="block p-2 text-xs hover:text-gray-300">History</a>
                            </div>
                        </div>
                    </nav>
                    @endif
            </div>

            <!-- Page Content -->
            <div class="flex-1 flex flex-col sm:ml-64">
                <!-- Top Navbar -->
                <header class="bg-white border-b border-gray-300 h-16 flex items-center px-4 sm:px-6">
                    <button @click="sidebarOpen = !sidebarOpen" class="sm:hidden text-black focus:outline-none mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path :class="{'hidden': sidebarOpen, 'inline-flex': !sidebarOpen }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            <path :class="{'hidden': !sidebarOpen, 'inline-flex': sidebarOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>

                    <div class="ml-auto flex items-center space-x-4">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-black bg-white hover:text-gray-700 focus:outline-none transition">
                                    <div>{{ Auth::user()->name }}</div>
                                    <svg class="w-4 h-4 ms-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                @if(auth()->user()->role_id == 2)
                                    <x-dropdown-link :href="route('agent.profile.edit')">Profile</x-dropdown-link>
                                @else
                                    <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                        Log Out
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>
                @if(auth()->user()->role_id == 2)
                    @if(!$package && $hitUrl)
                        <style>
                            .package-overlay{
                                position: fixed;
                                inset: 0;
                                background: rgba(15, 23, 42, 0.75);
                                backdrop-filter: blur(6px);
                                display: flex;
                                justify-content: center;
                                align-items: center;
                                z-index: 99999;
                                padding: 20px;
                                animation: fadeIn 0.3s ease;
                            }

                            .package-card{
                                width: 100%;
                                max-width: 430px;
                                background: #ffffff;
                                border-radius: 24px;
                                padding: 35px 30px;
                                text-align: center;
                                box-shadow: 0 20px 60px rgba(0,0,0,0.2);
                                animation: scaleIn 0.3s ease;
                                position: relative;
                                overflow: hidden;
                            }

                            .package-top{
                                width: 90px;
                                height: 90px;
                                margin: 0 auto 20px;
                                border-radius: 50%;
                                background: linear-gradient(135deg, #4f46e5, #8b5cf6);
                                display: flex;
                                justify-content: center;
                                align-items: center;
                                color: white;
                                font-size: 40px;
                                box-shadow: 0 10px 30px rgba(99,102,241,0.4);
                            }

                            .package-card h2{
                                font-size: 28px;
                                font-weight: 700;
                                color: #0f172a;
                                margin-bottom: 10px;
                            }

                            .package-card p{
                                font-size: 15px;
                                line-height: 1.7;
                                color: #64748b;
                                margin-bottom: 28px;
                            }

                            .package-btn{
                                display: inline-flex;
                                align-items: center;
                                justify-content: center;
                                width: 100%;
                                padding: 14px 20px;
                                border-radius: 14px;
                                background: linear-gradient(to right, #4f46e5, #8b5cf6);
                                color: white;
                                font-weight: 600;
                                font-size: 16px;
                                text-decoration: none;
                                transition: 0.3s ease;
                                box-shadow: 0 10px 25px rgba(99,102,241,0.3);
                            }

                            .package-btn:hover{
                                transform: translateY(-2px);
                                color: white;
                                box-shadow: 0 14px 35px rgba(99,102,241,0.45);
                            }

                            .package-note{
                                margin-top: 18px;
                                font-size: 13px;
                                color: #94a3b8;
                            }

                            @keyframes fadeIn{
                                from{
                                    opacity: 0;
                                }
                                to{
                                    opacity: 1;
                                }
                            }

                            @keyframes scaleIn{
                                from{
                                    opacity: 0;
                                    transform: scale(0.9);
                                }
                                to{
                                    opacity: 1;
                                    transform: scale(1);
                                }
                            }

                            @media(max-width: 576px){

                                .package-card{
                                    padding: 28px 22px;
                                    border-radius: 20px;
                                }

                                .package-card h2{
                                    font-size: 24px;
                                }

                                .package-top{
                                    width: 75px;
                                    height: 75px;
                                    font-size: 32px;
                                }
                            }
                        </style>
                        <div class="package-overlay">
                            <div class="package-card">
                                <div class="package-top">
                                    💎
                                </div>
                                <h2>Package Required</h2>
                                <p>
                                    You need an active listing package to add and manage properties on the platform.
                                </p>
                                <a href="{{ route('agent.packages') }}" class="package-btn">
                                    Buy Package
                                </a>
                                <div class="package-note">
                                    Unlock premium listing access instantly.
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
                <!-- Main Content -->
                <main class="flex-1 p-6 overflow-y-auto h-screen">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

        <!-- CKEDITOR -->
        <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

        <script src="{{ asset('js/script.js') }}"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {

                const editors = document.querySelectorAll('.editor');

                if (editors.length === 0) {
                    console.log("No editor elements found");
                    return;
                }

                editors.forEach((el, index) => {
                    ClassicEditor.create(el)
                    .then(editor => {
                        console.log("Editor loaded:", index);
                    })
                    .catch(error => {
                        console.error("Editor error:", error);
                    });
                });

            });
        </script>
    </body>
</html>