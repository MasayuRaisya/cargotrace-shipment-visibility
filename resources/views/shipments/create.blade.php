<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Shipment') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm">
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-50 text-red-700 rounded-md text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('shipments.store') }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Customer</label>
                            <select name="customer_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Carrier</label>
                            <select name="carrier_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($carriers as $carrier)
                                    <option value="{{ $carrier->id }}">{{ $carrier->name }} ({{ $carrier->code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Origin Port / Hub</label>
                            <select name="origin_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }} ({{ $loc->country }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Destination Port / Hub</label>
                            <select name="destination_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }} ({{ $loc->country }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Cargo Type</label>
                            <input type="text" name="cargo_type" placeholder="Contoh: Electronic Components" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Weight (kg)</label>
                            <input type="number" step="0.01" name="weight_kg" placeholder="1000" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Expected Departure</label>
                            <input type="datetime-local" name="expected_departure" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Expected Arrival (ETA)</label>
                            <input type="datetime-local" name="expected_arrival" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <a href="{{ route('shipments.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">Simpan Pengiriman</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>