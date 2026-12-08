<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Shipments Management') }}
            </h2>
            @if(Auth::user()->role !== 'customer')
                <a href="{{ route('shipments.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                    + New Shipment
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            <!-- Filter & Search -->
            <form method="GET" action="{{ route('shipments.index') }}" class="bg-white p-4 rounded-lg shadow-sm flex flex-wrap gap-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nomor Tracking (SHP-...)" class="border-gray-300 rounded-md shadow-sm text-sm flex-1">
                <select name="status" class="border-gray-300 rounded-md shadow-sm text-sm">
                    <option value="">Semua Status</option>
                    @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'] as $st)
                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-700">Filter</button>
            </form>

            <!-- Tabel Data -->
            <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left font-medium text-gray-500">Tracking Number</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-500">Customer</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-500">Origin &rarr; Destination</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-500">Carrier</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-500">Status</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-500">Condition</th>
                            <th class="px-6 py-3 text-right font-medium text-gray-500">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($shipments as $shipment)
                            <tr>
                                <td class="px-6 py-4 font-bold text-indigo-600">{{ $shipment->shipment_number }}</td>
                                <td class="px-6 py-4">{{ $shipment->customer->name }}</td>
                                <td class="px-6 py-4">{{ $shipment->origin->name }} &rarr; {{ $shipment->destination->name }}</td>
                                <td class="px-6 py-4">{{ $shipment->carrier->name }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ $shipment->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($shipment->is_delayed)
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            Delayed (+{{ $shipment->delay_hours }}h)
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            On Schedule
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('shipments.show', $shipment) }}" class="text-indigo-600 hover:underline font-medium">Track &amp; Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-6 text-center text-gray-500">Tidak ada data pengiriman ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $shipments->links() }}</div>
        </div>
    </div>
</x-app-layout>