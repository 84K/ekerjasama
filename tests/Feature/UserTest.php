<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

test('it creates a user with default unit_kerja role', function () {
    $user = User::create([
        'name' => 'Budi Santoso',
        'email' => 'budi@test.com',
        'password' => 'rahasia123',
    ]);

    expect($user->role)->toBe('unit_kerja');
    expect($user->isUnitKerja())->toBeTrue();
    expect($user->isAdmin())->toBeFalse();
    expect($user->isPimpinan())->toBeFalse();
    expect(Hash::check('rahasia123', $user->password))->toBeTrue();
});

test('it allows creating users with different roles', function () {
    $admin = User::create([
        'name' => 'Admin Pusat',
        'email' => 'admin@test.com',
        'password' => 'admin123',
        'role' => 'admin',
    ]);

    $pimpinan = User::create([
        'name' => 'Rektor Universitas',
        'email' => 'rektor@test.com',
        'password' => 'rektor123',
        'role' => 'pimpinan',
    ]);

    expect($admin->isAdmin())->toBeTrue();
    expect($pimpinan->isPimpinan())->toBeTrue();
});

test('it hashes password automatically on creation and updates', function () {
    $user = User::create([
        'name' => 'Ferry',
        'email' => 'ferry@test.com',
        'password' => 'ferrypass',
    ]);

    expect(Hash::check('ferrypass', $user->password))->toBeTrue();

    // Test update password
    $user->update([
        'password' => 'ferrynewpass',
    ]);

    expect(Hash::check('ferrynewpass', $user->password))->toBeTrue();
});

test('it recognizes shield super admin role as admin access', function () {
    $user = User::factory()->create([
        'role' => 'unit_kerja',
    ]);

    Role::create([
        'name' => 'super_admin',
        'guard_name' => 'web',
    ]);

    $user->assignRole('super_admin');

    expect($user->isAdmin())->toBeTrue();
    expect($user->hasRole('super_admin'))->toBeTrue();
});
