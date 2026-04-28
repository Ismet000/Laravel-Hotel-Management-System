<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Spatie\Permission\Models\Role;

#[Layout('layouts.admin')]
class Index extends Component
{
    public string $search = '';
    public array $roleByUser = [];

    public function mount(): void
    {
        // preload role selection for each user
        User::select('id')->get()->each(function ($u) {
            $this->roleByUser[$u->id] = $u->roles()->pluck('name')->first() ?? 'user';
        });
    }

    public function saveRole(int $userId): void
    {
        $role = $this->roleByUser[$userId] ?? 'user';

        // protect: don't remove your own admin by mistake
        if (auth()->id() === $userId && $role !== 'admin') {
            $this->addError('self', 'You cannot remove your own admin role.');
            return;
        }

        $user = User::findOrFail($userId);
        $user->syncRoles([$role]);

        session()->flash('message', 'Role updated ✅');
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search !== '', function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            })
            ->latest()
            ->get();

        $roles = Role::orderBy('name')->pluck('name')->toArray();

        return view('livewire.admin.users.index', compact('users', 'roles'));
    }
}
