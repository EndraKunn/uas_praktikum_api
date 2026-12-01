<?php

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('publik dapat melihat daftar dan detail kategori', function () {
    $category = Category::create([
        'name' => 'Kuliner Khas',
        'description' => 'Makanan dan minuman lokal',
    ]);

    $this->getJson('/api/categories')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Kuliner Khas');

    $this->getJson("/api/categories/{$category->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $category->id);
});

it('menolak pengelolaan kategori oleh user tanpa autentikasi atau non-admin', function () {
    $this->postJson('/api/categories', ['name' => 'Kerajinan'])->assertUnauthorized();

    $umkm = User::factory()->create(['role' => 'umkm']);
    Sanctum::actingAs($umkm, ['categories:manage']);

    $this->postJson('/api/categories', ['name' => 'Kerajinan'])->assertForbidden();

    $adminTanpaAbility = User::factory()->create(['role' => 'admin']);
    Sanctum::actingAs($adminTanpaAbility, ['products:read']);

    $this->postJson('/api/categories', ['name' => 'Kerajinan'])->assertForbidden();
});

it('admin dengan ability categories:manage dapat melakukan CRUD dan validasi kategori', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    Sanctum::actingAs($admin, ['categories:manage']);

    // Validasi gagal saat name kosong
    $this->postJson('/api/categories', ['name' => ''])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name']);

    // Create
    $create = $this->postJson('/api/categories', [
        'name' => 'Batik Banyuwangi',
        'description' => 'Produk batik lokal',
    ])->assertCreated()
        ->assertJsonPath('data.name', 'Batik Banyuwangi');

    $id = $create->json('data.id');

    // Validasi gagal saat nama duplikat
    $this->postJson('/api/categories', [
        'name' => 'Batik Banyuwangi',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['name']);

    // Update
    $this->putJson("/api/categories/{$id}", [
        'name' => 'Batik & Tenun',
        'description' => 'Update deskripsi',
    ])->assertOk()
        ->assertJsonPath('data.name', 'Batik & Tenun');

    // Delete
    $this->deleteJson("/api/categories/{$id}")->assertOk();
    $this->assertDatabaseMissing('categories', ['id' => $id]);
});
