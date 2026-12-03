<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('menolak akses produk tanpa token atau tanpa ability yang sesuai', function () {
    $this->getJson('/api/products')->assertOk();
    $this->postJson('/api/products', [])->assertUnauthorized();

    $user = User::factory()->create(['role' => 'umkm']);
    Sanctum::actingAs($user, ['products:read']);

    $this->postJson('/api/products', [])->assertForbidden();
});

it('pemilik umkm dapat membuat, membaca, mengubah, dan menghapus produk miliknya', function () {
    $owner = User::factory()->create(['role' => 'umkm']);
    $category = Category::create(['name' => 'Kopi Lokal']);
    Sanctum::actingAs($owner, ['products:read', 'products:create', 'products:update', 'products:delete']);

    // Validasi input tidak valid
    $this->postJson('/api/products', [
        'category_id' => 9999,
        'name' => '',
        'price' => -500,
        'stock' => -1,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['category_id', 'name', 'price', 'stock']);

    // Create
    $create = $this->postJson('/api/products', [
        'category_id' => $category->id,
        'name' => 'Kopi Robusta Ijen',
        'description' => 'Kemasan 250gr',
        'price' => 45000,
        'stock' => 4,
    ])->assertCreated()
        ->assertJsonPath('data.user_id', $owner->id)
        ->assertJsonPath('data.name', 'Kopi Robusta Ijen');

    $productId = $create->json('data.id');

    // Read list & detail
    $this->getJson('/api/products')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.stock_status', 'menipis');

    $this->getJson("/api/products/{$productId}")
        ->assertOk()
        ->assertJsonPath('data.id', $productId)
        ->assertJsonPath('data.stock_status', 'menipis');

    // Update
    $this->putJson("/api/products/{$productId}", [
        'category_id' => $category->id,
        'name' => 'Kopi Arabika Ijen',
        'description' => 'Kemasan 500gr',
        'price' => 75000,
        'stock' => 15,
    ])->assertOk()
        ->assertJsonPath('data.name', 'Kopi Arabika Ijen');

    // Delete
    $this->deleteJson("/api/products/{$productId}")->assertOk();
    $this->assertDatabaseMissing('products', ['id' => $productId]);
});

it('menolak ubah atau hapus produk milik orang lain dan mengizinkan admin', function () {
    $owner = User::factory()->create(['role' => 'umkm']);
    $otherUser = User::factory()->create(['role' => 'umkm']);
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::create(['name' => 'Makanan Ringan']);

    $product = Product::create([
        'user_id' => $owner->id,
        'category_id' => $category->id,
        'name' => 'Keripik Pisang',
        'price' => 15000,
        'stock' => 10,
    ]);

    // Pengguna lain ditolak 403
    Sanctum::actingAs($otherUser, ['products:update', 'products:delete']);

    $this->putJson("/api/products/{$product->id}", [
        'category_id' => $category->id,
        'name' => 'Dibajak',
        'price' => 1000,
        'stock' => 1,
    ])->assertForbidden();

    $this->deleteJson("/api/products/{$product->id}")->assertForbidden();

    // Admin diizinkan
    Sanctum::actingAs($admin, ['products:update', 'products:delete']);

    $this->putJson("/api/products/{$product->id}", [
        'category_id' => $category->id,
        'name' => 'Keripik Pisang Coklat',
        'price' => 18000,
        'stock' => 20,
    ])->assertOk();

    $this->deleteJson("/api/products/{$product->id}")->assertOk();
});
