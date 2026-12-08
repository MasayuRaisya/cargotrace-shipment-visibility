<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-white leading-tight">
                Tracking Detail: <span class="text-blue-400">{{ $shipment->shipment_number }}</span>
            </h2>
            <a href="{{ route('shipments.index') }}" class="text-sm text-slate-300 hover:text-white hover:underline">&larr; Back to Shipments</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-lg text-sm font-medium">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded-lg text-sm font-medium">{{ session('error') }}</div>
            @endif

            <!-- Shipment Overview -->
            <div class="bg-white p-6 rounded-lg shadow-sm grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <div class="text-xs text-gray-500 uppercase">Customer</div>
                    <div class="font-semibold text-gray-900">{{ $shipment->customer->name }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500 uppercase">Route</div>
                    <div class="font-semibold text-gray-900">{{ $shipment->origin->name }} &rarr; {{ $shipment->destination->name }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500 uppercase">Carrier &amp; Cargo</div>
                    <div class="font-semibold text-gray-900">{{ $shipment->carrier->name }} ({{ $shipment->cargo_type }} - {{ $shipment->weight_kg }} kg)</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500 uppercase">Current Status</div>
                    <div class="mt-1">
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-800">{{ $shipment->status }}</span>
                        @if($shipment->is_delayed)
                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800">
                                Delayed +{{ $shipment->delay_hours }}h ({{ $shipment->delay_severity }})
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Timeline & Add Tracking Form -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Shipment Tracking Timeline</h3>
                    <div class="border-l-2 border-blue-600 ml-3 space-y-6">
                        @foreach($shipment->trackingEvents as $event)
                            <div class="relative pl-6">
                                <span class="absolute -left-2 top-1.5 w-3.5 h-3.5 rounded-full bg-blue-600 border-2 border-white"></span>
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-gray-900 text-sm">{{ $event->status }} — {{ $event->location_name }}</span>
                                    <span class="text-xs text-gray-500">{{ $event->event_time->format('d M Y, H:i') }}</span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">{{ $event->description }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">Updated by: {{ $event->creator->name ?? 'System' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if(Auth::user()->role !== 'customer')
                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Add Tracking Update</h3>
                        <form method="POST" action="{{ route('shipments.tracking.store', $shipment) }}" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700">New Status</label>
                                <select name="status" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm text-sm p-2">
                                    @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'] as $st)
                                        <option value="{{ $st }}" {{ $shipment->status == $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Current Location</label>
                                <input type="text" name="location_name" placeholder="e.g. Singapore Hub" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm text-sm p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea name="description" rows="2" placeholder="Shipment milestone notes..." required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm text-sm p-2"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Updated ETA (Optional)</label>
                                <input type="datetime-local" name="estimated_arrival" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm text-sm p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Delay Reason (Optional)</label>
                                <input type="text" name="delay_reason" placeholder="e.g. Severe weather / port congestion" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm text-sm p-2">
                            </div>
                            <button type="submit" class="w-full py-2 px-4 bg-blue-600 text-white font-semibold text-sm rounded-md hover:bg-blue-700">
                                Save Tracking Update
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <!-- Shipment Exceptions Management -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Shipment Exceptions &amp; Incidents</h3>
                    <div class="space-y-3">
                        @forelse($shipment->exceptions as $ex)
                            <div class="p-4 rounded-lg border {{ $ex->status === 'RESOLVED' ? 'bg-gray-50 border-gray-200' : 'bg-red-50 border-red-200' }} flex justify-between items-center">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-sm {{ $ex->status === 'RESOLVED' ? 'text-gray-700' : 'text-red-700' }}">{{ $ex->type }}</span>
                                        <span class="px-2 py-0.5 text-xs rounded bg-white border font-semibold">{{ $ex->severity }}</span>
                                        <span class="px-2 py-0.5 text-xs rounded {{ $ex->status === 'RESOLVED' ? 'bg-green-100 text-green-800' : 'bg-red-200 text-red-900' }}">
                                            {{ $ex->status }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-700 mt-1">{{ $ex->description }}</p>
                                </div>

                                @if(Auth::user()->role !== 'customer' && $ex->status !== 'RESOLVED')
                                    <form method="POST" action="{{ route('exceptions.resolve', $ex) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 bg-green-600 text-white text-xs font-semibold rounded hover:bg-green-700">
                                            Mark Resolved
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No exceptions or incidents reported for this shipment.</p>
                        @endforelse
                    </div>
                </div>

                @if(Auth::user()->role !== 'customer')
                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Report Exception</h3>
                        <form method="POST" action="{{ route('shipments.exceptions.store', $shipment) }}" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Incident Type</label>
                                <select name="type" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm text-sm p-2">
                                    <option value="CUSTOMS_HOLD">CUSTOMS_HOLD</option>
                                    <option value="WEATHER_DELAY">WEATHER_DELAY</option>
                                    <option value="PORT_CONGESTION">PORT_CONGESTION</option>
                                    <option value="DOCUMENT_ISSUE">DOCUMENT_ISSUE</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Severity</label>
                                <select name="severity" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm text-sm p-2">
                                    <option value="LOW">LOW</option>
                                    <option value="MEDIUM" selected>MEDIUM</option>
                                    <option value="HIGH">HIGH</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea name="description" rows="2" placeholder="Describe the field incident..." required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm text-sm p-2"></textarea>
                            </div>
                            <button type="submit" class="w-full py-2 px-4 bg-red-600 text-white font-semibold text-sm rounded-md hover:bg-red-700">
                                Submit Exception Report
                            </button>
                        </form>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>