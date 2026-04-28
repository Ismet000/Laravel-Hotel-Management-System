<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold">Rooms</h1>
        <p class="text-gray-600 mt-1">Choose a room and send a booking request.</p>
    </div>


    <div class="bg-white rounded shadow p-4 grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">

        <div>
            <label class="text-sm block mb-1">Check-in</label>
            <input type="date"
                   wire:model.live="check_in"
                   class="border rounded px-3 py-2 w-full">
        </div>

        <div>
            <label class="text-sm block mb-1">Check-out</label>
            <input type="date"
                   wire:model.live="check_out"
                   class="border rounded px-3 py-2 w-full">
        </div>

        <div>
            <label class="text-sm block mb-1">Adults</label>
            <input type="number"
                   min="1"
                   wire:model.live="adults"
                   class="border rounded px-3 py-2 w-full">
        </div>

        <div>
            <label class="text-sm block mb-1">Children</label>
            <input type="number"
                   min="0"
                   wire:model.live="children"
                   class="border rounded px-3 py-2 w-full">
        </div>

        <div>
            <label class="text-sm block mb-1">Room type</label>
            <select wire:model.live="type"
                    class="border rounded px-3 py-2 w-full">
                <option value="">All</option>
                @foreach($types as $roomType)
                    <option value="{{ $roomType }}">{{ $roomType }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm block mb-1">Max price</label>
            <input type="number"
                   wire:model.live="max_price"
                   class="border rounded px-3 py-2 w-full"
                   placeholder="100">
        </div>

    </div>


    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        @forelse($rooms as $room)

            <a href="{{ route('rooms.show', $room->id) }}"
               class="bg-white rounded shadow hover:shadow-md transition p-4 block">

                @if($room->image_path)
                    <img class="w-full h-40 object-cover rounded mb-3"
                         src="{{ asset('storage/'.$room->image_path) }}">
                @else
                    <div class="w-full h-40 rounded mb-3 bg-gray-100 flex items-center justify-center text-gray-400">
                        No image
                    </div>
                @endif

                <div class="font-semibold">
                    Room {{ $room->number }}
                </div>

                <div class="text-sm text-gray-600">
                    {{ $room->type }} • Capacity {{ $room->capacity }}
                </div>

                <div class="mt-2 font-bold">
                    {{ $room->price_per_night }} / night
                </div>

            </a>

        @empty

            <div class="text-gray-500">
                No rooms available.
            </div>

        @endforelse

    </div>

</div>
