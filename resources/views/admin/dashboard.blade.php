<x-app-layout>
    <div class="p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Admin Overview</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Dashboard Cards: Black & White Theme -->
            <!-- Properties -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-black">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 uppercase">Properties</p>
                        <p class="text-2xl font-bold">{{ $totalProperties }}</p>
                    </div>
                    <div class="text-3xl">🏠</div>
                </div>
            </div>

            <!-- Property Types -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-black">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 uppercase">Property Types</p>
                        <p class="text-2xl font-bold">{{ $totalPropertyTypes }}</p>
                    </div>
                    <div class="text-3xl">📂</div>
                </div>
            </div>

            <!-- Space Uses -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-black">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 uppercase">Space Uses</p>
                        <p class="text-2xl font-bold">{{ $totalSpaceUses }}</p>
                    </div>
                    <div class="text-3xl">🏢</div>
                </div>
            </div>

            <!-- Agents -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-black">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 uppercase">Agents</p>
                        <p class="text-2xl font-bold">{{ $totalAgents }}</p>
                    </div>
                    <div class="text-3xl">👥</div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-black">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 uppercase">Filters</p>
                        <p class="text-2xl font-bold">{{ $totalFilters }}</p>
                    </div>
                    <div class="text-3xl">🔍</div>
                </div>
            </div>

            <!-- Buyers -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-black">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 uppercase">Buyers</p>
                        <p class="text-2xl font-bold">{{ $totalbuyers }}</p>
                    </div>
                    <div class="text-3xl">👥</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>