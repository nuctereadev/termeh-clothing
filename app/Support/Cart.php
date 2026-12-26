<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class Cart
{
    private const KEY = 'cart.items';

    public const FREE_SHIPPING_FROM = 2500000;
    public const SHIPPING_COST = 85000;

    public static function raw(): array
    {
        return Session::get(self::KEY, []);
    }

    public static function add(int $productId, int $qty = 1): void
    {
        $items = self::raw();
        $items[$productId] = min(20, ($items[$productId] ?? 0) + $qty);
        Session::put(self::KEY, $items);
    }

    public static function update(int $productId, int $qty): void
    {
        $items = self::raw();

        if ($qty < 1) {
            unset($items[$productId]);
        } else {
            $items[$productId] = min(20, $qty);
        }

        Session::put(self::KEY, $items);
    }

    public static function remove(int $productId): void
    {
        $items = self::raw();
        unset($items[$productId]);
        Session::put(self::KEY, $items);
    }

    public static function clear(): void
    {
        Session::forget(self::KEY);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    public static function summary(): array
    {
        $items = self::raw();
        $products = Product::whereIn('id', array_keys($items))->get()->keyBy('id');
        $lines = [];
        $subtotal = 0;

        foreach ($items as $id => $qty) {
            $product = $products->get($id);
            if (! $product) {
                continue;
            }

            $line = $product->price * $qty;
            $subtotal += $line;
            $lines[] = ['product' => $product, 'qty' => $qty, 'total' => $line];
        }

        $shipping = ($subtotal === 0 || $subtotal >= self::FREE_SHIPPING_FROM) ? 0 : self::SHIPPING_COST;

        return [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
        ];
    }
}
