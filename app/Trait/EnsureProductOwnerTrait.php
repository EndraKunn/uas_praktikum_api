<?php

namespace App\Trait;

use App\Models\Product;
use App\Support\ProductOwnership;
use Illuminate\Http\Request;

trait EnsureProductOwnerTrait
{
    private function ensureProductOwner(Request $request, Product $product): void
    {
        $user = $request->user();

        abort_unless(
            $user !== null && ProductOwnership::allows($user->id, $product->user_id, $user->role),
            403,
            'Produk ini hanya dapat diakses oleh pemiliknya atau admin.'
        );
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless(
            $request->user()?->isAdmin() === true,
            403,
            'Aksi ini hanya diperbolehkan untuk admin.'
        );
    }
}
