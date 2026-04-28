<?php

namespace App\Livewire\Admin;

use App\Models\Room;
use App\Models\Reservation;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Carbon\Carbon;

#[Layout('layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        // today date (YYYY-MM-DD)
        $today = Carbon::today()->toDateString();

        $totalRooms = Room::count();
        $activeRooms = Room::where('is_active', true)->count();

        // "Reservations today" = reservations where check_in is today and status is pending/confirmed
        $reservationsToday = Reservation::whereDate('check_in', $today)
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $pendingReservations = Reservation::where('status', 'pending')->count();
        $confirmedReservations = Reservation::where('status', 'confirmed')->count();

        // (Optional) latest 5 upcoming reservations (nice for dashboard)
        $upcoming = Reservation::with('room')
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('check_in', '>=', $today)
            ->orderBy('check_in')
            ->limit(5)
            ->get();

        return view('livewire.admin.dashboard', compact(
            'totalRooms',
            'activeRooms',
            'reservationsToday',
            'pendingReservations',
            'confirmedReservations',
            'upcoming'
        ));
    }
}
