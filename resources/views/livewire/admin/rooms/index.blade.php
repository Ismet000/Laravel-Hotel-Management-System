<div class="space-y-4">
    <div class="bg-white p-4 rounded shadow flex items-center justify-between gap-4">
        <h1 class="text-xl font-bold">Rooms</h1>

        <input class="border rounded px-3 py-2 w-72"
               placeholder="Search number or type..."
               wire:model.live="search">
    </div>

    @if (session('message'))
        <div class="bg-green-50 border border-green-200 text-green-800 p-3 rounded">
            {{ session('message') }}
        </div>
    @endif

    <div class="bg-white p-4 rounded shadow">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold">{{ $editingId ? 'Edit Room' : 'Add Room' }}</h2>

            <button type="button" class="text-sm underline" wire:click="resetForm">Reset</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3">
            <div>
                <label class="text-sm">Room Number</label>
                <input class="border rounded px-3 py-2 w-full" wire:model="number" placeholder="101">
                @error('number') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm">Type</label>
                <input class="border rounded px-3 py-2 w-full" wire:model="type" placeholder="Single / Double / Suite">
                @error('type') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm">Capacity</label>
                <input type="number" class="border rounded px-3 py-2 w-full" wire:model="capacity" min="1" max="20">
                @error('capacity') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm">Price per night</label>
                <input class="border rounded px-3 py-2 w-full" wire:model="price_per_night" placeholder="50.00">
                @error('price_per_night') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="text-sm">Description</label>
                <textarea class="border rounded px-3 py-2 w-full" wire:model="description" rows="3"></textarea>
                @error('description') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm">Image</label>
                <input type="file" class="border rounded px-3 py-2 w-full" wire:model="image">
                @error('image') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div class="flex items-center gap-2 mt-6">
                <input type="checkbox" wire:model="is_active">
                <span class="text-sm">Active</span>
            </div>
        </div>

        <button class="mt-4 bg-slate-900 text-white px-4 py-2 rounded" wire:click="save">
            {{ $editingId ? 'Update' : 'Create' }}
        </button>
    </div>

    <div class="bg-white p-4 rounded shadow overflow-x-auto">
        <h2 class="font-semibold mb-3">Rooms List</h2>

        <table class="min-w-full text-sm">
            <thead>
            <tr class="text-left border-b">
                <th class="py-2">#</th>
                <th>Type</th>
                <th>Cap.</th>
                <th>Price</th>
                <th>Status</th>
                <th class="w-44">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($rooms as $r)
                <tr class="border-b">
                    <td class="py-2">{{ $r->number }}</td>
                    <td>{{ $r->type }}</td>
                    <td>{{ $r->capacity }}</td>
                    <td>{{ $r->price_per_night }}</td>
                    <td>
                        @if($r->is_active)
                            <span class="text-green-700">Active</span>
                        @else
                            <span class="text-gray-500">Inactive</span>
                        @endif
                    </td>
                    <td class="space-x-2">
                        <button class="underline" wire:click.prevent="edit({{ $r->id }})">Edit</button>
                        <button class="text-red-600 underline" wire:click="delete({{ $r->id }})"
                                onclick="return confirm('Delete this room?')">Delete</button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
