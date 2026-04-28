<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold">Dashboard</h1>
        <p class="text-gray-600 mt-1">Hotel overview and quick stats</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded shadow p-4">
            <div class="text-sm text-gray-500">Total rooms</div>
            <div class="text-3xl font-bold mt-1">{{ $totalRooms }}</div>
        </div>

        <div class="bg-white rounded shadow p-4">
            <div class="text-sm text-gray-500">Active rooms</div>
            <div class="text-3xl font-bold mt-1">{{ $activeRooms }}</div>
        </div>

        <div class="bg-white rounded shadow p-4">
            <div class="text-sm text-gray-500">Reservations today</div>
            <div class="text-3xl font-bold mt-1">{{ $reservationsToday }}</div>
        </div>

        <div class="bg-white rounded shadow p-4">
            <div class="text-sm text-gray-500">Pending</div>
            <div class="text-3xl font-bold mt-1">{{ $pendingReservations }}</div>
        </div>

        <div class="bg-white rounded shadow p-4">
            <div class="text-sm text-gray-500">Confirmed</div>
            <div class="text-3xl font-bold mt-1">{{ $confirmedReservations }}</div>
        </div>
    </div>

    <div class="bg-white rounded shadow p-4">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold">Upcoming check-ins (next 5)</h2>
            <a href="{{ route('admin.reservations') }}" class="text-sm underline">View all</a>
        </div>

        <div class="mt-3 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                <tr class="text-left border-b">
                    <th class="py-2">Guest</th>
                    <th>Room</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                @forelse($upcoming as $r)
                    <tr class="border-b">
                        <td class="py-2">{{ $r->guest_name }}</td>
                        <td>{{ $r->room?->number }} ({{ $r->room?->type }})</td>
                        <td>{{ $r->check_in }}</td>
                        <td>{{ $r->check_out }}</td>
                        <td>{{ ucfirst($r->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="py-3 text-gray-500" colspan="5">No upcoming reservations.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
