<nav x-data="{ sidebarOpen: false }" class="flex h-screen bg-red-50">

    <!-- Sidebar -->
    <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
class="fixed inset-y-0 left-0 w-64 bg-black text-white transform transition-transform duration-300 z-50 overflow-y-auto h-screen">

        <!-- Logo -->
        <div class="p-5 text-xl font-bold border-b border-red-600">
            Admin Panel
        </div>

        <!-- Sidebar Links -->
        <nav class="flex-1 p-4 space-y-2">

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" 
               class="block px-4 py-2 rounded hover:bg-red-600 {{ request()->routeIs('admin.dashboard') ? 'bg-red-900 font-bold' : '' }}">
               Dashboard
            </a>

            <!-- Property Types -->
            <div x-data="{ open: {{ request()->routeIs('admin.property-types.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" 
                        class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-red-600 transition">
                    <span class="text-sm font-medium">Property Types</span>
                    <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-red-500 ml-3">
                    <a href="{{ route('admin.property-types.index') }}" class="block p-2 text-xs hover:text-yellow-300">All Property Types</a>
                    <a href="{{ route('admin.property-types.create') }}" class="block p-2 text-xs hover:text-yellow-300">Add Property Type</a>
                </div>
            </div>

            <!-- Space Uses -->
            <div x-data="{ open: {{ request()->routeIs('admin.attributes.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-red-600 transition">
                    <span class="text-sm font-medium">Space Uses</span>
                    <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-red-500 ml-3">
                    <a href="{{ route('admin.attributes.index') }}" class="block p-2 text-xs hover:text-yellow-300">All Space Uses</a>
                    <a href="{{ route('admin.attributes.create') }}" class="block p-2 text-xs hover:text-yellow-300">Add Space Use</a>
                </div>
            </div>

            <!-- Properties -->
            <div x-data="{ open: {{ request()->routeIs('admin.properties.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-red-600 transition">
                    <span class="text-sm font-medium">Properties</span>
                    <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-red-500 ml-3">
                    <a href="{{ route('admin.properties.index') }}" class="block p-2 text-xs hover:text-yellow-300">All Properties</a>
                    <a href="{{ route('admin.properties.create') }}" class="block p-2 text-xs hover:text-yellow-300">Add Property</a>
                    <a href="{{ route('admin.properties.index') }}?filter=1" class="block p-2 text-xs hover:text-yellow-300">Filter Properties</a>
                </div>
            </div>

            <!-- Agents -->
            <div x-data="{ open: {{ request()->routeIs('admin.agents.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-red-600 transition">
                    <span class="text-sm font-medium">Agents</span>
                    <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-red-500 ml-3">
                    <a href="{{ route('admin.agents.index') }}" class="block p-2 text-xs hover:text-yellow-300">All Agents</a>
                    <a href="{{ route('admin.agents.create') }}" class="block p-2 text-xs hover:text-yellow-300">Add Agent</a>
                </div>
            </div>

            <!-- Filters -->
            <div x-data="{ open: {{ request()->routeIs('admin.filters.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-red-600 transition">
                    <span class="text-sm font-medium">Filters</span>
                    <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-cloak class="mt-1 space-y-1 px-4 border-l border-red-500 ml-3">
                    <a href="{{ route('admin.filters.index') }}" class="block p-2 text-xs hover:text-yellow-300">All Filters</a>
                    <a href="{{ route('admin.filters.create') }}" class="block p-2 text-xs hover:text-yellow-300">Add Filter</a>
                </div>
            </div>

        </nav>
    </div>

    <!-- Page Content -->
    <div class="flex-1 flex flex-col">

        <!-- Top Navbar -->
        <header class="bg-white border-b border-red-200 h-16 flex items-center px-4 sm:px-6">
            <button @click="sidebarOpen = !sidebarOpen" class="sm:hidden text-red-700 focus:outline-none mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path :class="{'hidden': sidebarOpen, 'inline-flex': !sidebarOpen }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path :class="{'hidden': !sidebarOpen, 'inline-flex': sidebarOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <div class="ml-auto flex items-center space-x-4">
                <!-- User Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-red-700 bg-white hover:text-red-900 focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>
                            <svg class="w-4 h-4 ms-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 p-6 overflow-auto">
            {{ $slot }}
        </main>
    </div>
</nav>