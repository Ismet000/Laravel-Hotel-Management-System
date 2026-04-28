<?php

namespace App\Livewire\Public\Rooms;

use App\Models\Room;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.web')]
class Index extends Component
{
    public string $check_in = '';
    public string $check_out = '';
    public int $adults = 1;
    public int $children = 0;
    public string $type = '';
    public string $max_price = '';

    public function mount(): void
    {
        $this->check_in = now()->toDateString();
        $this->check_out = now()->addDay()->toDateString();
    }

    public function getTotalGuestsProperty(): int
    {
        return $this->adults + $this->children;
    }

    public function resetFilters(): void
    {
        $this->check_in = now()->toDateString();
        $this->check_out = now()->addDay()->toDateString();
        $this->adults = 1;
        $this->children = 0;
        $this->type = '';
        $this->max_price = '';
        $this->resetErrorBag();
    }

    private function validateSearch(): void
    {
        $this->resetErrorBag();

        if ($this->check_in !== '' && $this->check_out !== '') {
            if ($this->check_out <= $this->check_in) {
                $this->addError('check_out', 'Check-out must be after check-in.');
            }
        }

        if ($this->adults < 1) {
            $this->adults = 1;
        }

        if ($this->children < 0) {
            $this->children = 0;
        }
    }

    public function render()
    {
        $this->validateSearch();

        $rooms = Room::search([
            'guests' => $this->totalGuests,
            'type' => $this->type,
            'max_price' => $this->max_price,
        ])
            ->when(!$this->getErrorBag()->has('check_out'), function ($query) {
                $query->available($this->check_in, $this->check_out);
            })
            ->orderBy('number')
            ->get();

        $types = Room::query()
            ->where('is_active', true)
            ->select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view('livewire.public.rooms.index', [
            'rooms' => $rooms,
            'types' => $types,
        ]);
    }
}
