<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Livewire\Test;
use App\Livewire\Admin\Users\Index as AdminUsersIndex;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\Rooms\Index as AdminRoomsIndex;
use App\Livewire\Admin\Reservations\Index as AdminReservationsIndex;
use App\Livewire\Admin\Availability\Index as AdminAvailabilityIndex;
use App\Livewire\Public\Rooms\Index as PublicRoomsIndex;
use App\Livewire\Public\Rooms\Show as PublicRoomsShow;
use Illuminate\Http\Request;

// this one is added for language switch
Route::post('/language-switch', function () {
    $locale = request('locale');

    if (!in_array($locale, ['en', 'sq'])) {
        $locale = 'en';
    }

    session(['locale' => $locale]);

    return back();
})->name('language.switch');
//

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', Test::class);

Route::get('/rooms', PublicRoomsIndex::class)->name('rooms.index');
Route::get('/rooms/{room}', PublicRoomsShow::class)->name('rooms.show');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', AdminDashboard::class)->name('admin.dashboard');
    Route::get('/users', AdminUsersIndex::class)->name('admin.users');
    Route::get('/rooms', AdminRoomsIndex::class)->name('admin.rooms');
    Route::get('/reservations', AdminReservationsIndex::class)->name('admin.reservations');
    Route::get('/availability', AdminAvailabilityIndex::class)->name('admin.availability');
});

require __DIR__.'/auth.php';


