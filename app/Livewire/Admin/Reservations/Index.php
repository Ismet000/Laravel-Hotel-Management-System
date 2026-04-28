<?php

namespace App\Livewire\Admin\Reservations;

use App\Models\Reservation;
use App\Models\Room;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Mail\ReservationConfirmedMail;
use App\Mail\ReservationCancelledMail;
use Illuminate\Support\Facades\Mail;

#[Layout('layouts.admin')]
class Index extends Component
{
    public string $search = '';

    public ?int $editingId = null;

    public int $room_id = 0;
    public string $guest_name = '';
    public ?string $phone = null;
    public string $check_in = '';
    public string $check_out = '';
    public string $status = 'pending';

    public array $statuses = ['pending', 'confirmed', 'cancelled'];

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->room_id = 0;
        $this->guest_name = '';
        $this->phone = null;
        $this->check_in = '';
        $this->check_out = '';
        $this->status = 'pending';
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $r = Reservation::findOrFail($id);

        $this->editingId = $r->id;
        $this->room_id = $r->room_id;
        $this->guest_name = $r->guest_name;
        $this->phone = $r->phone;
        $this->check_in = (string) $r->check_in;
        $this->check_out = (string) $r->check_out;
        $this->status = $r->status;

        $this->resetErrorBag();
    }



    private function roomIsAvailable(int $roomId, string $checkIn, string $checkOut, ?int $ignoreId = null): bool
    {
        // Overlap rule:
        // existing.check_in < new.check_out AND existing.check_out > new.check_in
        $q = Reservation::query()
            ->where('room_id', $roomId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn);

        if ($ignoreId) {
            $q->where('id', '!=', $ignoreId);
        }

        return !$q->exists();
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('manage reservations'), 403);

        $this->validate([
            'room_id' => 'required|integer|exists:rooms,id',
            'guest_name' => 'required|min:2|max:255',
            'phone' => 'nullable|max:50',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        // availability check (only if not cancelled)
        if ($this->status !== 'cancelled') {
            $ok = $this->roomIsAvailable(
                $this->room_id,
                $this->check_in,
                $this->check_out,
                $this->editingId
            );

            if (!$ok) {
                $this->addError('room_id', 'This room is not available for the selected dates.');
                return;
            }
        }

        if ($this->editingId) {
            $r = Reservation::findOrFail($this->editingId);
            $r->update([
                'room_id' => $this->room_id,
                'guest_name' => $this->guest_name,
                'phone' => $this->phone,
                'check_in' => $this->check_in,
                'check_out' => $this->check_out,
                'status' => $this->status,
            ]);
        } else {
            Reservation::create([
                'room_id' => $this->room_id,
                'guest_name' => $this->guest_name,
                'phone' => $this->phone,
                'check_in' => $this->check_in,
                'check_out' => $this->check_out,
                'status' => $this->status,
            ]);
        }

        session()->flash('message', 'Reservation saved ✅');
        $this->resetForm();
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()->can('manage reservations'), 403);
        Reservation::where('id', $id)->delete();
        session()->flash('message', 'Reservation deleted ✅');
    }

    public function render()
    {
        $rooms = Room::where('is_active', true)->orderBy('number')->get();

        $reservations = Reservation::query()
            ->with('room')
            ->when($this->search !== '', function ($q) {
                $q->where('guest_name', 'like', "%{$this->search}%")
                    ->orWhere('phone', 'like', "%{$this->search}%");
            })
            ->latest()
            ->get();

        return view('livewire.admin.reservations.index', compact('reservations', 'rooms'));
    }

    public function confirm(int $id): void
    {
        abort_unless(auth()->user()->can('manage reservations'), 403);

        $r = \App\Models\Reservation::findOrFail($id);

        if ($r->status === 'cancelled') {
            $this->addError('status', 'Cancelled reservation cannot be confirmed.');
            return;
        }

        $ok = $this->roomIsAvailable($r->room_id, (string)$r->check_in, (string)$r->check_out, $r->id);
        if (!$ok) {
            $this->addError('room_id', 'Room is not available for these dates.');
            return;
        }

        $r->update(['status' => 'confirmed']);

        //this part is for email
        if (!empty($r->guest_email)) {
            Mail::to($r->guest_email)
                ->send(new ReservationConfirmedMail($r));
        }


        session()->flash('message', 'Reservation confirmed ✅');
    }

    public function cancel(int $id): void
    {
        abort_unless(auth()->user()->can('manage reservations'), 403);

        $r = \App\Models\Reservation::findOrFail($id);
        $r->update(['status' => 'cancelled']);


        if (!empty($r->guest_email)) {
            Mail::to($r->guest_email)
                ->send(new ReservationCancelledMail($r));
        }

        session()->flash('message', 'Reservation cancelled ✅');
    }

}
