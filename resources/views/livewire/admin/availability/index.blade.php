<div class="space-y-4">
    <div class="bg-white p-4 rounded shadow">
        <h1 class="text-xl font-bold">Availability</h1>
        <p class="text-gray-600 mt-1">Choose dates to see which rooms are free.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-4">
            <div>
                <label class="text-sm">Check-in</label>
                <input type="date" class="border rounded px-3 py-2 w-full" wire:model.live="check_in">
                @error('check_in') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm">Check-out</label>
                <input type="date" class="border rounded px-3 py-2 w-full" wire:model.live="check_out">
                @error('check_out') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div class="flex items-end">
                <div class="text-sm text-gray-500">
                    Showing overlap with <b>{{ $check_in }}</b> → <b>{{ $check_out }}</b>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white p-4 rounded shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
            <tr class="text-left border-b">
                <th class="py-2">Room</th>
                <th>Type</th>
                <th>Capacity</th>
                <th>Price</th>
                <th>Status</th>
                <th>Conflicts</th>
            </tr>
            </thead>

            <tbody>
            @foreach($rooms as $room)
                @php
                    $conflicts = $busyByRoom[$room->id] ?? collect();
                    $isBusy = $conflicts->count() > 0;
                @endphp

                <tr class="border-b align-top">
                    <td class="py-2 font-semibold">{{ $room->number }}</td>
                    <td>{{ $room->type }}</td>
                    <td>{{ $room->capacity }}</td>
                    <td>{{ $room->price_per_night }}</td>

                    <td>
                        @if($isBusy)
                            <span class="inline-block px-2 py-1 rounded bg-red-100 text-red-800">Not available</span>
                        @else
                            <span class="inline-block px-2 py-1 rounded bg-green-100 text-green-800">Available</span>
                        @endif
                    </td>

                    <td class="py-2">
                        @if($isBusy)
                            <div class="space-y-2">
                                @foreach($conflicts as $r)
                                    <div class="border rounded p-2 bg-gray-50">
                                        <div><b>Guest:</b> {{ $r->guest_name }}</div>
                                        <div><b>Dates:</b> {{ $r->check_in }} → {{ $r->check_out }}</div>
                                        <div><b>Status:</b> {{ ucfirst($r->status) }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <span class="text-gray-500">—</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
