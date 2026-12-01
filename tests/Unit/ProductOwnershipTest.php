<?php

use App\Support\ProductOwnership;

test('memeriksa aturan kepemilikan produk dan akses admin', function (int $userId, ?int $ownerId, ?string $role, bool $expected) {
    expect(ProductOwnership::allows($userId, $ownerId, $role))->toBe($expected);
})->with([
    'pemilik sah' => [7, 7, 'umkm', true],
    'pengguna lain' => [8, 7, 'umkm', false],
    'tanpa owner' => [7, null, 'umkm', false],
    'admin bypass kepemilikan' => [99, 7, 'admin', true],
]);

test('menentukan status stok produk secara akurat', function (int $stock, string $expected) {
    expect(ProductOwnership::stockStatus($stock))->toBe($expected);
})->with([
    'stok nol' => [0, 'habis'],
    'stok menipis batas bawah' => [1, 'menipis'],
    'stok menipis batas atas' => [5, 'menipis'],
    'stok tersedia' => [6, 'tersedia'],
]);
