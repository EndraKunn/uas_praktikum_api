<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('dapat mendaftarkan user umkm baru dengan validasi lengkap', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Pelaku UMKM',
        'email' => 'umkm@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('user.role', 'umkm');

    $this->assertDatabaseHas('users', [
        'email' => 'umkm@example.com',
        'role' => 'umkm',
    ]);
});

it('gagal registrasi jika validasi tidak terpenuhi', function () {
    User::factory()->create(['email' => 'terpakai@example.com']);

    $this->postJson('/api/register', [
        'name' => '',
        'email' => 'terpakai@example.com',
        'password' => '123',
        'password_confirmation' => 'beda',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'password']);
});

it('login memberikan token dan abilities sesuai mode dan role', function () {
    $admin = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => 'password123',
        'role' => 'admin',
    ]);

    $this->postJson('/api/login', [
        'email' => 'admin@example.com',
        'password' => 'password123',
        'mode' => 'manage',
    ])->assertOk()
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonFragment(['categories:manage'])
        ->assertJsonFragment(['products:create']);
});

it('gagal login dengan kredensial salah atau mode tidak valid', function () {
    User::factory()->create([
        'email' => 'user@example.com',
        'password' => 'password123',
    ]);

    $this->postJson('/api/login', [
        'email' => 'user@example.com',
        'password' => 'salah',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);

    $this->postJson('/api/login', [
        'email' => 'user@example.com',
        'password' => 'password123',
        'mode' => 'superadmin',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['mode']);
});

it('dapat mengakses profil dan logout dengan token sanctum', function () {
    $user = User::factory()->create(['name' => 'Budi UMKM', 'role' => 'umkm']);

    $this->getJson('/api/profile')->assertUnauthorized();

    Sanctum::actingAs($user, ['products:read']);

    $this->getJson('/api/profile')
        ->assertOk()
        ->assertJsonPath('data.email', $user->email);

    $token = $user->createToken('test-token', ['products:read'])->plainTextToken;

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/logout')
        ->assertOk()
        ->assertJsonPath('success', true);
});
