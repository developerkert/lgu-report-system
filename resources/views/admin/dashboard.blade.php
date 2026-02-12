<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Admin Dashboard</h2>
    </x-slot>

    <div class="p-6 space-y-6">
        <div class="grid md:grid-cols-5 gap-4">
            <div class="bg-white shadow rounded p-4"><div class="text-sm text-gray-500">Total</div><div class="text-2xl font-bold">{{ $stats['total'] }}</div></div>
            <div class="bg-white shadow rounded p-4"><div class="text-sm text-gray-500">Open</div><div class="text-2xl font-bold">{{ $stats['open'] }}</div></div>
            <div class="bg-white shadow rounded p-4"><div class="text-sm text-gray-500">Resolved</div><div class="text-2xl font-bold">{{ $stats['resolved'] }}</div></div>
            <div class="bg-white shadow rounded p-4"><div class="text-sm text-gray-500">Closed</div><div class="text-2xl font-bold">{{ $stats['closed'] }}</div></div>
            <div class="bg-white shadow rounded p-4"><div class="text-sm text-gray-500">Today</div><div class="text-2xl font-bold">{{ $stats['today'] }}</div></div>
        </div>

        <div class="bg-white shadow rounded overflow-hidden">
            <div class="p-4 border-b font-semibold">Recent Reports</div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">Ticket</th>
                        <th class="p-3 text-left">Category</th>
                        <th class="p-3 text-left">Title</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-left">Office</th>
                        <th class="p-3 text-left">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentReports as $r)
                        <tr class="border-t">
                            <td class="p-3">{{ $r->ticket_no }}</td>
                            <td class="p-3">{{ $r->category?->name }}</td>
                            <td class="p-3">{{ $r->title }}</td>
                            <td class="p-3 uppercase">{{ $r->status }}</td>
                            <td class="p-3">{{ $r->office?->name ?? '-' }}</td>
                            <td class="p-3">{{ $r->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-4 text-center text-gray-500">No reports yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
