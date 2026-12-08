<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('CargoTrace — Global Shipment Visibility') }}
            </h2>
            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800 uppercase">
                Role: {{ Auth::user()->role }}
            </span>
        </div>
    </x-slot>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- 1. KPI Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-indigo-600">
                    <div class="text-sm font-medium text-gray-500">Total Shipments</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalShipments }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-500">
                    <div class="text-sm font-medium text-gray-500">Active / In Transit</div>
                    <div class="mt-2 text-3xl font-bold text-blue-600">{{ $inTransitCount }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-red-500">
                    <div class="text-sm font-medium text-gray-500">Delayed Shipments</div>
                    <div class="mt-2 text-3xl font-bold text-red-600">{{ $delayedCount }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-green-500">
                    <div class="text-sm font-medium text-gray-500">Delivered</div>
                    <div class="mt-2 text-3xl font-bold text-green-600">{{ $deliveredCount }}</div>
                </div>
            </div>

            <!-- 2. Peta Global (Leaflet) & Grafik Carrier (Chart.js) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Peta Interaktif -->
                <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Live Global Shipment Map</h3>
                    <div id="shipmentMap" class="w-full h-80 rounded-lg border border-gray-200 z-0"></div>
                </div>

                <!-- Grafik Carrier -->
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Shipments by Carrier</h3>
                    <div class="relative h-64">
                        <canvas id="carrierChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- 3. Tabel Pengiriman Terbaru & Exception Aktif -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Tabel Pengiriman -->
                <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-sm overflow-x-auto">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Recent Shipments</h3>
                        <a href="{{ route('shipments.index') }}" class="text-sm text-indigo-600 hover:underline">View All &rarr;</a>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Tracking #</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Route</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Carrier</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Status</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500">Delay</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($shipments->take(5) as $ship)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-indigo-600">
                                        <a href="{{ route('shipments.show', $ship) }}">{{ $ship->shipment_number }}</a>
                                    </td>
                                    <td class="px-4 py-3">{{ $ship->origin->code }} &rarr; {{ $ship->destination->code }}</td>
                                    <td class="px-4 py-3">{{ $ship->carrier->name }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800 font-semibold">
                                            {{ $ship->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($ship->is_delayed)
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 font-semibold">
                                                +{{ $ship->delay_hours }}h ({{ $ship->delay_severity }})
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">On Time</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">Belum ada data pengiriman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Exception Alerts -->
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Active Exceptions</h3>
                    <div class="space-y-3">
                        @forelse($openExceptions as $ex)
                            <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-bold text-red-700">{{ $ex->type }}</span>
                                    <span class="text-xs px-2 py-0.5 bg-red-200 text-red-900 rounded">{{ $ex->severity }}</span>
                                </div>
                                <div class="text-sm font-semibold text-gray-800 mt-1">
                                    {{ $ex->shipment->shipment_number }}
                                </div>
                                <p class="text-xs text-gray-600 mt-1">{{ $ex->description }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Tidak ada exception aktif saat ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Leaflet & Chart.js Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Inisialisasi Peta Leaflet
            const map = L.map('shipmentMap').setView([10.0, 60.0], 2);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const shipments = @json($shipments);
            shipments.forEach(ship => {
                if (ship.origin && ship.destination) {
                    const originCoords = [parseFloat(ship.origin.latitude), parseFloat(ship.origin.longitude)];
                    const destCoords = [parseFloat(ship.destination.latitude), parseFloat(ship.destination.longitude)];

                    L.marker(originCoords).addTo(map).bindPopup(`<b>Origin:</b> ${ship.origin.name}<br>Shipment: ${ship.shipment_number}`);
                    L.marker(destCoords).addTo(map).bindPopup(`<b>Destination:</b> ${ship.destination.name}<br>Shipment: ${ship.shipment_number}`);

                    const lineColor = ship.is_delayed ? '#dc2626' : '#2563eb';
                    L.polyline([originCoords, destCoords], { color: lineColor, weight: 3, dashArray: '5, 5' }).addTo(map);
                }
            });

            // Inisialisasi Chart.js Carrier
            const carriers = @json($carriers);
            const ctx = document.getElementById('carrierChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: carriers.map(c => c.name),
                    datasets: [{
                        data: carriers.map(c => c.shipments_count),
                        backgroundColor: ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b'],
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                }
            });
        });
    </script>
</x-app-layout>