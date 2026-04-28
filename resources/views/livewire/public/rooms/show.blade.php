<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded shadow p-4">
        <a href="{{ route('rooms.index') }}" class="text-sm underline">← Back to rooms</a>

        <h1 class="text-2xl font-bold mt-3">Room {{ $room->number }}</h1>
        <p class="text-gray-600">{{ $room->type }} • Capacity {{ $room->capacity }}</p>

        <div class="mt-4">
            @if($room->image_path)
                <img class="w-full h-64 object-cover rounded"
                     src="{{ asset('storage/'.$room->image_path) }}" alt="Room">
            @else
                <div class="w-full h-64 rounded bg-gray-100 flex items-center justify-center text-gray-400">
                    No image
                </div>
            @endif
        </div>

        <div>
            <label>Email</label>

            <input
                type="email"
                wire:model="guest_email"
                class="border rounded px-3 py-2 w-full"
                placeholder="john@email.com">

            @error('guest_email')
            <div class="text-red-600 text-sm">{{ $message }}</div>
            @enderror

        </div>

        <div class="mt-4">
            <div class="font-bold text-lg">{{ $room->price_per_night }} / night</div>

            @if($room->description)
                <p class="text-gray-700 mt-2">{{ $room->description }}</p>
            @endif
        </div>

        @error('room')
        <div class="mt-3 bg-red-50 border border-red-200 text-red-700 p-2 rounded">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class="bg-white rounded shadow p-4">
        <h2 class="text-xl font-bold">Request booking</h2>
        <p class="text-gray-600 text-sm mt-1">Submit your details. Staff will confirm your booking.</p>

        @if (session('message'))
            <div class="mt-3 bg-green-50 border border-green-200 text-green-800 p-3 rounded">
                {{ session('message') }}
            </div>
        @endif

        <div class="mt-4 space-y-3">
            <div>
                <label class="text-sm">Full name</label>
                <input class="border rounded px-3 py-2 w-full" wire:model="guest_name" placeholder="John Doe">
                @error('guest_name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm">Phone (optional)</label>
                <input class="border rounded px-3 py-2 w-full" wire:model="phone" placeholder="+389...">
                @error('phone') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm">Email</label>

                <input
                    type="email"
                    class="border rounded px-3 py-2 w-full"
                    wire:model="guest_email"
                    placeholder="john@email.com"
                >

                @error('guest_email')
                <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="text-sm">Check-in</label>
                    <input type="date" class="border rounded px-3 py-2 w-full" wire:model="check_in">
                    @error('check_in') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm">Check-out</label>
                    <input type="date" class="border rounded px-3 py-2 w-full" wire:model="check_out">
                    @error('check_out') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>
            </div>

            <button class="bg-slate-900 text-white px-4 py-2 rounded"
                    wire:click="requestBooking">
                Send request
            </button>
        </div>
    </div>
</div>
