<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Notifications') }}
            </h2>
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white text-xs font-semibold rounded hover:bg-blue-700">
                    Mark All as Read
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-3">
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-lg text-sm">{{ session('success') }}</div>
            @endif

            @forelse($notifications as $notif)
                <div class="p-4 rounded-lg shadow-sm border {{ $notif->is_read ? 'bg-white border-gray-200' : 'bg-blue-50 border-blue-300' }}">
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">{{ $notif->title }}</h4>
                            <p class="text-sm text-gray-700 mt-1">{{ $notif->message }}</p>
                            @if($notif->shipment)
                                <a href="{{ route('shipments.show', $notif->shipment) }}" class="inline-block mt-2 text-xs text-blue-600 font-semibold hover:underline">
                                    View Shipment &rarr;
                                </a>
                            @endif
                        </div>
                        <span class="text-xs text-gray-500">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            @empty
                <div class="bg-white p-6 rounded-lg shadow-sm text-center text-gray-500 text-sm">
                    No notifications found.
                </div>
            @endforelse

            <div>{{ $notifications->links() }}</div>
        </div>
    </div>
</x-app-layout>