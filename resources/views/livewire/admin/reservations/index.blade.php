<div class="space-y-4">

    <div class="bg-white p-4 rounded shadow flex items-center justify-between gap-4">
        <h1 class="text-xl font-bold">Reservations</h1>

        <input class="border rounded px-3 py-2 w-72"
               placeholder="Search guest or phone..."
               wire:model.live="search">
    </div>

    @if (session('message'))
        <div class="bg-green-50 border border-green-200 text-green-800 p-3 rounded">
            {{ session('message') }}
        </div>
    @endif

    <div class="bg-white p-4 rounded shadow">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold">{{ $editingId ? 'Edit Reservation' : 'Add Reservation' }}</h2>
            <button class="text-sm underline" wire:click="resetForm">Reset</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3">

            <div>
                <label class="text-sm">Room</label>
                <select class="border rounded px-3 py-2 w-full" wire:model="room_id">
                    <option value="0">-- choose room --</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->number }} - {{ $room->type }}</option>
                    @endforeach
                </select>
                @error('room_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm">Status</label>
                <select class="border rounded px-3 py-2 w-full" wire:model="status">
                    @foreach($statuses as $s)
                        <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                @error('status') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm">Guest name</label>
                <input class="border rounded px-3 py-2 w-full" wire:model="guest_name" placeholder="John Doe">
                @error('guest_name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm">Phone</label>
                <input class="border rounded px-3 py-2 w-full" wire:model="phone" placeholder="+389...">
                @error('phone') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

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

        <button class="mt-4 bg-slate-900 text-white px-4 py-2 rounded" wire:click="save">
            {{ $editingId ? 'Update' : 'Create' }}
        </button>
    </div>

    <div class="bg-white p-4 rounded shadow overflow-x-auto">
        <h2 class="font-semibold mb-3">Reservations List</h2>

        <table class="min-w-full text-sm">
            <thead>
            <tr class="text-left border-b">
                <th class="py-2">Guest</th>
                <th>Phone</th>
                <th>Room</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
                <th class="w-44">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($reservations as $r)
                <tr class="border-b">
                    <td class="py-2">{{ $r->guest_name }}</td>
                    <td>{{ $r->phone }}</td>
                    <td>{{ $r->room?->number }} ({{ $r->room?->type }})</td>
                    <td>{{ $r->check_in }}</td>
                    <td>{{ $r->check_out }}</td>
                    <td>{{ ucfirst($r->status) }}</td>
                    <td class="space-x-2">
                        <button class="underline" wire:click="edit({{ $r->id }})">Edit</button>

                        @if($r->status === 'pending')
                            <button class="text-green-700 underline" wire:click="confirm({{ $r->id }})">
                                Confirm
                            </button>

                            <button class="text-orange-700 underline" wire:click="cancel({{ $r->id }})">
                                Cancel
                            </button>
                        @elseif($r->status === 'confirmed')
                            <button class="text-orange-700 underline" wire:click="cancel({{ $r->id }})">
                                Cancel
                            </button>
                        @endif

                        <button class="text-red-600 underline" wire:click="delete({{ $r->id }})"
                                onclick="return confirm('Delete this reservation?')">
                            Delete
                        </button>
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

</div>
