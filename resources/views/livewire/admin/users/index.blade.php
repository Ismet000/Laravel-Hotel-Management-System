<div class="space-y-4">
    <div class="bg-white p-4 rounded shadow">
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-xl font-bold">Users</h1>

            <input
                class="border rounded px-3 py-2 w-72"
                placeholder="Search name or email..."
                wire:model.live="search"
            >
        </div>

        @if (session('message'))
            <div class="mt-3 text-green-700 bg-green-50 border border-green-200 p-2 rounded">
                {{ session('message') }}
            </div>
        @endif

        @error('self')
        <div class="mt-3 text-red-700 bg-red-50 border border-red-200 p-2 rounded">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class="bg-white p-4 rounded shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
            <tr class="text-left border-b">
                <th class="py-2">Name</th>
                <th>Email</th>
                <th class="w-56">Role</th>
                <th class="w-28">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($users as $u)
                <tr class="border-b">
                    <td class="py-2">{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>

                    <td>
                        <select class="border rounded px-2 py-1 w-52"
                                wire:model="roleByUser.{{ $u->id }}">
                            @foreach($roles as $r)
                                <option value="{{ $r }}">{{ $r }}</option>
                            @endforeach
                        </select>
                    </td>

                    <td>
                        <button class="bg-slate-900 text-white px-3 py-1 rounded"
                                wire:click="saveRole({{ $u->id }})">
                            Save
                        </button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
