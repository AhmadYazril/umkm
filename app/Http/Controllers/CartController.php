<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuOption;
use App\Models\Table;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum('line_total');
        $tables = Table::where('is_active', true)->get();

        return view('public.cart', compact('cart', 'total', 'tables'));
    }

    public function add(Request $request, Menu $menu)
    {
        $request->validate([
            'qty' => 'required|integer|min:1|max:20',
            'options' => 'nullable|array',
        ]);

        $availableStock = $menu->stock !== null ? max(0, (int) $menu->stock) : null;
        if (! $menu->is_available || ($availableStock !== null && $availableStock <= 0)) {
            return back()->with('error', "Stok {$menu->name} sedang habis atau tidak tersedia.");
        }

        $cart = session('cart', []);
        $existingQtyForMenu = (int) collect($cart)
            ->filter(fn (array $item): bool => (int) ($item['menu_id'] ?? 0) === $menu->id)
            ->sum('qty');
        $requestedTotalQty = $existingQtyForMenu + (int) $request->qty;

        if ($availableStock !== null && $requestedTotalQty > $availableStock) {
            return back()
                ->withInput()
                ->with('error', "Stok {$menu->name} tinggal {$availableStock} lagi. Jumlah pesanan tidak boleh melebihi stok yang tersedia.");
        }
        $key = $menu->id.'_'.md5(json_encode($request->options ?? []));
        $price = $menu->price;

        // Tambah harga dari options (addon) — hanya opsi milik menu ini
        $optionsData = [];
        if ($request->options) {
            foreach ($request->options as $optionId) {
                $opt = $menu->options()->find($optionId);
                if ($opt) {
                    $price += $opt->price;
                    $optionsData[] = [
                        'id' => $opt->id,
                        'name' => $opt->name,
                        'price' => $opt->price,
                    ];
                }
            }
        }

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $request->qty;
            $cart[$key]['line_total'] = $cart[$key]['qty'] * $price;
        } else {
            $cart[$key] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'menu_name' => $menu->name,
                'price' => $price,
                'unit_price' => $price,
                'qty' => $request->qty,
                'options' => $optionsData,
                'line_total' => $request->qty * $price,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('success', $menu->name.' ditambahkan ke keranjang.');
    }

    public function remove(Request $request)
    {
        $cart = session('cart', []);
        $key = $request->key ?? $request->cart_key;
        if ($key && isset($cart[$key])) {
            unset($cart[$key]);
        }
        session(['cart' => $cart]);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear()
    {
        session()->forget('cart');

        return back()->with('success', 'Keranjang dikosongkan.');
    }
}
