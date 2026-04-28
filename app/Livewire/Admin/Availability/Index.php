<?php

namespace App\Livewire\Admin\Availability;

use App\Models\Room;
use App\Models\Reservation;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class Index extends Component
{
    public string $check_in = '';
    public string $check_out = '';

    public function mount(): void
    {
        // Default: today and tomorrow (you can change)
        $this->check_in = now()->toDateString();
        $this->check_out = now()->addDay()->toDateString();
    }

    private function overlaps(string $startA, string $endA, string $startB, string $endB): bool
    {
        // overlap if: A.start < B.end AND A.end > B.start
        return $startA < $endB && $endA > $startB;
    }

    public function render()
    {
        abort_unless(auth()->user()->can('view availability'), 403);

        $this->validate([
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
        ]);

        $rooms = Room::orderBy('number')->get();

        // Get all reservations that overlap with selected date range
        $overlappingReservations = Reservation::query()
            ->with('room')
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('check_in', '<', $this->check_out)
            ->where('check_out', '>', $this->check_in)
            ->get()
            ->groupBy('room_id');

        return view('livewire.admin.availability.index', [
            'rooms' => $rooms,
            'busyByRoom' => $overlappingReservations,
        ]);
    }
}
