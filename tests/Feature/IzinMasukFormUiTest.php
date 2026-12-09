<?php

use App\Models\Role;
use App\Models\User;
use Livewire\Livewire;

it('hides the form and shows the qr card after a successful submission', function () {
    $role = Role::create([
        'name' => 'Siswa',
        'guard_name' => 'web',
    ]);

    $user = User::factory()->create([
        'name' => 'Budi Santoso',
        'kelas' => 'XI RPL 1',
        'role_id' => $role->id,
    ]);

    actingAs($user);

    Livewire::test('students.izin-masuk')
        ->assertSee('Form Izin Masuk')
        ->set('alasan', 'Sakit')
        ->call('save')
        ->assertDontSee('Form Izin Masuk')
        ->assertSee('QR Code Izin Masuk');
});

it('renders the history table with mobile-friendly labels', function () {
    $role = Role::create([
        'name' => 'Siswa',
        'guard_name' => 'web',
    ]);

    $user = User::factory()->create([
        'name' => 'Budi Santoso',
        'kelas' => 'XI RPL 1',
        'role_id' => $role->id,
    ]);

    actingAs($user);

    Livewire::test('students.history-masuk')
        ->assertSee('history-mobile-table')
        ->assertSee('data-label="Tanggal"')
        ->assertSee('data-label="Action"');
});
