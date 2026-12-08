<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('System Audit Logs') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left font-medium text-gray-500">Timestamp</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-500">User</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-500">Action</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-500">Entity</th>
                            <th class="px-6 py-3 text-left font-medium text-gray-500">Details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($logs as $log)
                            <tr>
                                <td class="px-6 py-4 text-gray-600">{{ $log->created_at->format('d M Y, H:i:s') }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $log->user->name ?? 'System' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                                <td class="px-6 py-4 text-xs font-mono text-gray-600">{{ json_encode($log->details) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-gray-500">No audit logs recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>{{ $logs->links() }}</div>
        </div>
    </div>
</x-app-layout>