<?php

namespace App\Livewire\Admin\Rooms;

use App\Models\Room;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithFileUploads;

    public string $search = '';

    public ?int $editingId = null;

    public string $number = '';
    public string $type = '';
    public string $guest_email = '';
    public int $capacity = 1;
    public $price_per_night = '';
    public ?string $description = null;
    public bool $is_active = true;

    public $image; // uploaded file

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->number = '';
        $this->type = '';
        $this->capacity = 1;
        $this->price_per_night = '';
        $this->description = null;
        $this->is_active = true;
        $this->image = null;
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $room = Room::findOrFail($id);

        $this->editingId = $room->id;
        $this->number = $room->number;
        $this->type = $room->type;
        $this->capacity = $room->capacity;
        $this->price_per_night = $room->price_per_night;
        $this->description = $room->description;
        $this->is_active = (bool)$room->is_active;

        $this->image = null;
        $this->resetErrorBag();
    }



    public function save(): void
    {
        abort_unless(auth()->user()->can('manage rooms'), 403);

        $rules = [
            'number' => 'required|min:1|max:50|unique:rooms,number' . ($this->editingId ? ',' . $this->editingId : ''),
            'type' => 'required|min:2|max:100',
            'capacity' => 'required|integer|min:1|max:20',
            'price_per_night' => 'required|numeric|min:0',
            'description' => 'nullable|max:5000',
            'is_active' => 'boolean',
            'image' => 'nullable|image|max:2048', // 2MB
        ];

        $this->validate($rules);

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('rooms', 'public'); // storage/app/public/rooms/...
        }

        if ($this->editingId) {
            $room = Room::findOrFail($this->editingId);
            $room->update([
                'number' => $this->number,
                'type' => $this->type,
                'capacity' => $this->capacity,
                'price_per_night' => $this->price_per_night,
                'description' => $this->description,
                'is_active' => $this->is_active,
                'image_path' => $imagePath ?? $room->image_path,
            ]);
        } else {
            Room::create([
                'number' => $this->number,
                'type' => $this->type,
                'capacity' => $this->capacity,
                'price_per_night' => $this->price_per_night,
                'description' => $this->description,
                'is_active' => $this->is_active,
                'image_path' => $imagePath,
            ]);
        }

        session()->flash('message', 'Room saved ✅');
        $this->resetForm();
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()->can('manage rooms'), 403);
        Room::where('id', $id)->delete();
        session()->flash('message', 'Room deleted ✅');
    }

    public function render()
    {
        $rooms = Room::query()
            ->when($this->search !== '', function ($q) {
                $q->where('number', 'like', "%{$this->search}%")
                    ->orWhere('type', 'like', "%{$this->search}%");
            })
            ->latest()
            ->get();

        return view('livewire.admin.rooms.index', compact('rooms'));
    }
}
