<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('shop.index', [
            'products' => $products,
        ]);
    }

    public function checkout(Request $request, Product $product): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login', [
                'redirect' => route('shop.index'),
            ])->with('status', 'Silakan masuk terlebih dahulu untuk memesan produk GenRe Store.');
        }

        $user = $request->user();

        if (! $user->is_active) {
            abort(403, 'Akun tidak aktif.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $order = DB::transaction(function () use ($product, $user, $validated): Order {
                $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);

                if (! $lockedProduct->is_active) {
                    throw new \RuntimeException('Produk sedang tidak tersedia.');
                }

                $qty = (int) $validated['quantity'];

                if ($lockedProduct->stock < $qty) {
                    throw new \RuntimeException('Stok produk tidak mencukupi.');
                }

                $subtotal = $lockedProduct->price * $qty;

                $order = Order::create([
                    'user_id' => $user->id,
                    'order_code' => 'GRS-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                    'total_amount' => $subtotal,
                    'status' => 'pending',
                    'notes' => $validated['notes'] ?? null,
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $lockedProduct->id,
                    'quantity' => $qty,
                    'unit_price' => $lockedProduct->price,
                    'subtotal' => $subtotal,
                ]);

                $lockedProduct->decrement('stock', $qty);

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['shop' => $e->getMessage()]);
        }

        return back()->with('status', "Pesanan {$order->order_code} berhasil dibuat dan tercatat di riwayat.");
    }
}