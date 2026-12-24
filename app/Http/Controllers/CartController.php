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

        $effectiveStock = $menu->effectiveStock();
        if (! $menu->is_available || $effectiveStock <= 0) {
            return back()->with('error', "Menu '{$menu->name}' sedang habis.");
        }

        $cart = session('cart', []);
        $existingQtyForMenu = (int) collect($cart)
            ->where('menu_id', $menu->id)
            ->sum('qty');
        $requestedQty = (int) $request->qty;

        if ($existingQtyForMenu + $requestedQty > $effectiveStock) {
            return back()->with('error', "Stok {$menu->name} tersisa {$effectiveStock}, tidak bisa menambah melebihi stok.");
        }

        $key = $menu->id.'_'.md5(json_encode($request->options ?? []));
        $price = $menu->price;

        // Tambah harga dari options (addon)
        $optionsData = [];
        if ($request->options) {
            foreach ($request->options as $optionId) {
                $opt = MenuOption::find($optionId);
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
