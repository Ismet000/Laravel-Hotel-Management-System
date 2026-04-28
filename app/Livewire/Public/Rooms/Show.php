<?php

namespace App\Livewire\Public\Rooms;

use App\Models\Room;
use App\Models\Reservation;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Mail\ReservationCreatedMail;
use Illuminate\Support\Facades\Mail;
#[Layout('layouts.web')]
class Show extends Component
{
    public Room $room;

    public string $guest_name = '';
    public string $guest_email = '';
    public ?string $phone = null;
    public string $check_in = '';
    public string $check_out = '';

    public function mount(Room $room): void
    {
        $this->room = $room;

        // default dates
        $this->check_in = now()->toDateString();
        $this->check_out = now()->addDay()->toDateString();
    }



    private function roomIsAvailable(int $roomId, string $checkIn, string $checkOut): bool
    {
        return !Reservation::query()
            ->where('room_id', $roomId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->exists();
    }

    public function requestBooking(): void
    {
        if (!$this->room->is_active) {
            $this->addError('room', 'This room is not available right now.');
            return;
        }

        $this->validate([
            'guest_name' => 'required|min:2|max:255',
            'guest_email' => 'required|email|max:255',
            'phone' => 'nullable|max:50',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
        ]);

        if (!$this->roomIsAvailable($this->room->id, $this->check_in, $this->check_out)) {
            $this->addError('check_in', 'This room is not available for the selected dates.');
            return;
        }

//        Reservation::create([
//            'room_id' => $this->room->id,
//            'guest_name' => $this->guest_name,
//            'guest_email' => $this->guest_email,
//            'phone' => $this->phone,
//            'check_in' => $this->check_in,
//            'check_out' => $this->check_out,
//            'status' => 'pending',
//        ]);

        $reservation = Reservation::create([
            'room_id' => $this->room->id,
            'guest_name' => $this->guest_name,
            'guest_email' => $this->guest_email,
            'phone' => $this->phone,
            'check_in' => $this->check_in,
            'check_out' => $this->check_out,
            'status' => 'pending',
        ]);

        $reservation->load('room');

        Mail::to($reservation->guest_email)
            ->send(new ReservationCreatedMail($reservation));

        // Clear form
        $this->guest_name = '';
        $this->phone = null;

        session()->flash('message', 'Your booking request was sent ✅ We will confirm it soon.');
    }

    public function render()
    {
        return view('livewire.public.rooms.show');
    }
}
