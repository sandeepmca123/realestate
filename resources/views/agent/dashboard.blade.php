<x-app-layout>
<style>
    .modal-overlay{
        position:fixed;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background:rgba(0,0,0,0.6);
        display:flex;
        justify-content:center;
        align-items:center;
        z-index:9999;
    }

    .modal-box{
        background:white;
        padding:30px;
        border-radius:12px;
        text-align:center;
        width:350px;
        box-shadow:0 10px 30px rgba(0,0,0,0.3);
    }

    .modal-box h3{
        margin-bottom:10px;
    }
</style>
    <div class="p-6 md:p-8 bg-gray-50 min-h-screen">

        <!-- HEADER -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">
                    Agent Workspace
                </h2>

                <p class="text-gray-500 mt-1">
                    Welcome back! Here's your platform overview.
                </p>
            </div>
        </div>

        <!-- STATS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">

            <!-- Properties -->
            <div class="group bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-xl transition duration-300 hover:-translate-y-1">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">
                            Properties
                        </p>

                        <h3 class="text-4xl font-bold text-gray-900 mt-3">
                            {{ $totalProperties }}
                        </h3>

                        <p class="text-sm text-green-600 mt-2">
                            Total listed properties
                        </p>
                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-sky-100 flex items-center justify-center text-3xl group-hover:scale-110 transition">
                        🏠
                    </div>

                </div>
            </div>

            <!-- Teams -->
            <div class="group bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-xl transition duration-300 hover:-translate-y-1">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">
                            Teams
                        </p>

                        <h3 class="text-4xl font-bold text-gray-900 mt-3">
                            {{ $totalTeams }}
                        </h3>

                        <p class="text-sm text-blue-600 mt-2">
                            Active teams
                        </p>
                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-indigo-100 flex items-center justify-center text-3xl group-hover:scale-110 transition">
                        👥
                    </div>

                </div>
            </div>

            <!-- Inquiries -->
            <div class="group bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-xl transition duration-300 hover:-translate-y-1">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">
                            Inquiries
                        </p>

                        <h3 class="text-4xl font-bold text-gray-900 mt-3">
                            {{ $totalInquiries }}
                        </h3>

                        <p class="text-sm text-orange-600 mt-2">
                            Customer inquiries
                        </p>
                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-orange-100 flex items-center justify-center text-3xl group-hover:scale-110 transition">
                        📩
                    </div>

                </div>
            </div>

            {{-- ================= SUBSCRIPTION STATUS CARD ================= --}}
            @if($activeSubscription)
                <div class="group bg-gradient-to-br from-emerald-500 to-green-600 rounded-3xl p-6 shadow-lg text-white hover:shadow-2xl transition duration-300 hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium uppercase tracking-wide text-white/80">
                                Subscription Status
                            </p>

                            <h3 class="text-3xl font-bold mt-3">
                                Active Plan
                            </h3>

                            <p class="text-sm mt-2 text-white/80">
                                Your listing subscription is active
                            </p>

                            @if(isset($activeSubscription->expires_at))
                                <p class="text-xs mt-3 bg-white/20 inline-block px-3 py-1 rounded-full">
                                    Expire: {{ \Carbon\Carbon::parse($activeSubscription->expires_at)->format('d M Y') }}
                                </p>
                            @endif
                        </div>

                        <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center text-3xl">
                            ✅
                        </div>
                    </div>
                </div>
            @else
                {{-- NO SUBSCRIPTION --}}
                <div class="group bg-gradient-to-br from-red-500 to-orange-500 rounded-3xl p-6 shadow-lg text-white hover:shadow-2xl transition duration-300 hover:-translate-y-1">
                    <div class="flex items-center justify-between gap-5">
                        <div>
                            <p class="text-sm font-medium uppercase tracking-wide text-white/80">
                                Subscription Required
                            </p>

                            <h3 class="text-3xl font-bold mt-3">
                                No Active Plan
                            </h3>

                            <p class="text-sm mt-2 text-white/80">
                                Purchase a subscription to add and manage properties
                            </p>

                            <a href="{{ route('agent.packages') }}"
                                class="inline-flex items-center gap-2 mt-5 bg-white text-red-500 font-semibold px-5 py-2.5 rounded-xl hover:bg-gray-100 transition">

                                Purchase Subscription
                            </a>
                        </div>

                        <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center text-3xl shrink-0">
                            💳
                        </div>
                    </div>
                </div>
            @endif

        </div>

        <div class="mt-10">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        Analytics Overview
                    </h2>

                    <p class="text-sm text-gray-500">
                        Property performance insights
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-800">
                            📊 Property Views
                        </h3>

                        <span class="text-xs px-3 py-1 bg-sky-100 text-sky-600 rounded-full">
                            Last 7/30 Days
                        </span>
                    </div>

                    <div class="h-[300px]">
                        <canvas id="viewsChart"></canvas>
                    </div>
                </div>

                <!-- INQUIRIES CHART -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-800">
                            📩 Inquiries Trend
                        </h3>

                        <span class="text-xs px-3 py-1 bg-orange-100 text-orange-600 rounded-full">
                            Customer Activity
                        </span>
                    </div>

                    <div class="h-[300px]">
                        <canvas id="inquiriesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // Shared styling
            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            font: {
                                size: 12
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        grid: {
                            color: "#f3f4f6"
                        }
                    }
                }
            };

            // ================= VIEWS CHART =================
            new Chart(document.getElementById('viewsChart'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($labels) !!},
                    datasets: [{
                        label: 'Views',
                        data: {!! json_encode($viewsData) !!},
                        borderColor: '#0ea5e9',
                        backgroundColor: 'rgba(14,165,233,0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointBackgroundColor: '#0ea5e9'
                    }]
                },
                options: commonOptions
            });

            // ================= INQUIRIES CHART =================
            new Chart(document.getElementById('inquiriesChart'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($labels) !!},
                    datasets: [{
                        label: 'Inquiries',
                        data: {!! json_encode($inquiriesData) !!},
                        backgroundColor: 'rgba(249,115,22,0.7)',
                        borderRadius: 10,
                        borderSkipped: false
                    }]
                },
                options: commonOptions
            });

        });
    </script>
</x-app-layout>