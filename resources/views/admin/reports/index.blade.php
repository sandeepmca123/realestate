<x-app-layout>

<div class="p-6">

    <h2 class="text-xl font-bold mb-5">Analytics Dashboard</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Views Chart -->
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-bold mb-3">Property Views</h3>
            <canvas id="viewsChart"></canvas>
        </div>

        <!-- Inquiries Chart -->
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-bold mb-3">Inquiries</h3>
            <canvas id="inquiriesChart"></canvas>
        </div>

        <!-- Agent Performance -->
        <div class="bg-white p-4 shadow rounded md:col-span-2">
            <h3 class="font-bold mb-3">Agent Performance</h3>
            <canvas id="agentChart"></canvas>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        // Views Chart
        new Chart(document.getElementById('viewsChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Views',
                    data: {!! json_encode($viewsData) !!},
                    borderWidth: 2
                }]
            }
        });

        // Inquiries Chart
        new Chart(document.getElementById('inquiriesChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Inquiries',
                    data: {!! json_encode($inquiriesData) !!},
                    borderWidth: 2
                }]
            }
        });

        // Agent Performance
        new Chart(document.getElementById('agentChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($agentNames) !!},
                datasets: [
                    {
                        label: 'Views',
                        data: {!! json_encode($agentViews) !!},
                        borderWidth: 2
                    },
                    {
                        label: 'Inquiries',
                        data: {!! json_encode($agentInquiries) !!},
                        borderWidth: 2
                    }
                ]
            }
        });

    });
</script>
</x-app-layout>