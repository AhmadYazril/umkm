<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuOption;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang Anda kosong.');
        }

        $orderModeDineIn = in_array((string) Setting::get('order_mode_dine_in', '1'), ['1', 'true', 'yes'], true);
        if (! $orderModeDineIn) {
            return back()->with('error', 'Layanan pemesanan makan di tempat / kafe sedang dinonaktifkan sementara oleh admin.')->withInput();
        }
        $tables = Table::where('is_active', true)->get();
        $total = collect($cart)->sum('line_total');

        return view('public.cart', compact('cart', 'total', 'tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'order_type' => 'required|in:dine_in,take_away,pre_order',
            'table_id' => 'nullable|exists:tables,id',
            'payment_method' => 'required|in:cash,qris,transfer',
            'notes' => 'nullable|string|max:500',
            'pickup_at' => 'nullable|date',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang Anda kosong.');
        }

        $orderModeDineIn = in_array((string) Setting::get('order_mode_dine_in', '1'), ['1', 'true', 'yes'], true);
        if (! $orderModeDineIn) {
            return back()->with('error', 'Layanan pemesanan makan di tempat / kafe sedang dinonaktifkan sementara oleh admin.')->withInput();
        }

        try {
            $txResult = DB::transaction(function () use ($request, $cart) {
                $lockedMenus = [];
                $requestedQtyByMenuId = [];
                $normalizedItems = [];

                foreach ($cart as $item) {
                    $qty = max(1, (int) ($item['qty'] ?? 1));
                    $menuId = $item['menu_id'] ?? null;
                    $menu = null;

                    if (is_numeric($menuId)) {
                        $mid = (int) $menuId;
                        $menu = $lockedMenus[$mid] ?? Menu::with('options')->whereKey($mid)->lockForUpdate()->first();
                        if ($menu) {
                            $lockedMenus[$menu->id] = $menu;
                        }
                    }

                    if ($menu) {
                        if (! $menu->is_available) {
                            return [
                                'error' => true,
                                'message' => "Menu '{$menu->name}' sedang tidak tersedia saat ini.",
                            ];
                        }

                        $requestedQtyByMenuId[$menu->id] = ($requestedQtyByMenuId[$menu->id] ?? 0) + $qty;
                        if ($menu->stock !== null && (int) $menu->stock < $requestedQtyByMenuId[$menu->id]) {
                            return [
                                'error' => true,
                                'message' => "Stok '{$menu->name}' tersisa {$menu->stock} porsi.",
                            ];
                        }

                        $unitPrice = (int) $menu->price;
                        if ($menu->options->isNotEmpty() && ! empty($item['options']) && is_array($item['options'])) {
                            $optionPricesByName = $menu->options->keyBy(fn (MenuOption $opt) => strtolower(trim($opt->name)));
                            foreach ($item['options'] as $selectedOpt) {
                                $optLabel = is_array($selectedOpt)
                                    ? strtolower(trim((string) ($selectedOpt['name'] ?? $selectedOpt['value'] ?? '')))
                                    : strtolower(trim((string) $selectedOpt));
                                if ($optLabel !== '' && $optionPricesByName->has($optLabel)) {
                                    $unitPrice += max(0, (int) $optionPricesByName->get($optLabel)->price);
                                }
                            }
                        }

                        $menuName = $menu->name;
                        $resolvedMenuId = $menu->id;
                    } else {
                        $unitPrice = max(0, (int) ($item['unit_price'] ?? 0));
                        $menuName = (string) ($item['menu_name'] ?? 'Menu');
                        $resolvedMenuId = null;
                    }

                    $normalizedItems[] = [
                        'menu_id' => $resolvedMenuId,
                        'menu_name' => $menuName,
                        'unit_price' => $unitPrice,
                        'qty' => $qty,
                        'options' => $item['options'] ?? null,
                        'notes' => $item['notes'] ?? NucomuController::formatItemOptionsText($item),
                        'line_total' => $unitPrice * $qty,
                    ];
                }

                $subtotal = (int) collect($normalizedItems)->sum('line_total');

                // Generate kode pesanan unik
                $date = Carbon::now()->format('Ymd');
                $count = Order::whereDate('created_at', today())->count() + 1;
                $code = 'NCM-'.$date.'-'.str_pad((string) $count, 3, '0', STR_PAD_LEFT);
                while (Order::where('code', $code)->exists()) {
                    $count++;
                    $code = 'NCM-'.$date.'-'.str_pad((string) $count, 3, '0', STR_PAD_LEFT);
                }

                $orderPayload = [
                    'code' => $code,
                    'customer_name' => $request->customer_name,
                    'customer_phone' => $request->customer_phone,
                    'order_type' => $request->order_type,
                    'table_id' => $request->table_id,
                    'notes' => $request->notes,
                    'subtotal' => $subtotal,
                    'total' => $subtotal,
                    'payment_method' => $request->payment_method,
                    'payment_status' => 'unpaid',
                    'status' => 'pending',
                    'pickup_at' => $request->pickup_at,
                ];

                if (Schema::hasColumn('orders', 'order_channel')) {
                    $orderPayload['order_channel'] = Order::CHANNEL_DIRECT;
                }
                if (Schema::hasColumn('orders', 'service_type')) {
                    $orderPayload['service_type'] = $request->order_type === 'take_away'
                        ? Order::SERVICE_TAKEAWAY
                        : Order::SERVICE_DINE_IN;
                }

                $order = Order::create($orderPayload);

                foreach ($normalizedItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $item['menu_id'],
                        'menu_name' => $item['menu_name'],
                        'unit_price' => $item['unit_price'],
                        'qty' => $item['qty'],
                        'options' => $item['options'],
                        'notes' => $item['notes'],
                        'line_total' => $item['line_total'],
                    ]);
                }

                foreach ($requestedQtyByMenuId as $mid => $deductQty) {
                    $lockedMenu = $lockedMenus[$mid] ?? null;
                    if ($lockedMenu && $lockedMenu->stock !== null) {
                        $newStock = max(0, (int) $lockedMenu->stock - $deductQty);
                        $lockedMenu->update([
                            'stock' => $newStock,
                            'is_available' => $newStock > 0,
                        ]);
                    }
                }

                return [
                    'error' => false,
                    'order' => $order,
                ];
            });

            if (! empty($txResult['error'])) {
                return back()->with('error', $txResult['message'])->withInput();
            }

            /** @var Order $order */
            $order = $txResult['order'];

            session()->forget('cart');

            return redirect()->route('order.confirmation', $order->code);

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.')->withInput();
        }
    }

    public function confirmation($code)
    {
        $order = Order::where('code', $code)->with('items')->firstOrFail();
        $whatsapp = Setting::get('cafe_whatsapp', '');
        $hideLiveTracking = in_array((string) Setting::get('hide_live_tracking', '0'), ['1', 'true', 'yes'], true);

        $waUrl = null;
        if (! empty($whatsapp)) {
            $cleanWa = preg_replace('/[^0-9]/', '', $whatsapp);
            if (str_starts_with($cleanWa, '0')) {
                $cleanWa = '62'.substr($cleanWa, 1);
            }
            if ($hideLiveTracking) {
                $cafeName = Setting::get('cafe_name', config('nucomu.brand.name', 'Nucomu Cafe'));
                $lines = [
                    '🧾 *STRUK PESANAN '.strtoupper($cafeName).'*',
                    '================================',
                    '*No. Pesanan:* #'.$order->code,
                    '*Nama Pemesan:* '.$order->customer_name,
                    '--------------------------------',
                    '*Daftar Menu:*',
                ];
                foreach ($order->items as $idx => $it) {
                    $num = $idx + 1;
                    $optText = NucomuController::formatItemOptionsText($it);
                    $line = $num.'. '.$it->menu_name.' ('.$it->qty.'x @ Rp '.number_format($it->unit_price, 0, ',', '.').') = Rp '.number_format($it->line_total, 0, ',', '.');
                    if ($optText) {
                        $line .= "\n   - ".$optText;
                    }
                    $lines[] = $line;
                }
                $lines[] = '--------------------------------';
                $lines[] = '*TOTAL PEMBAYARAN: Rp '.number_format($order->total, 0, ',', '.').'*';
                if ($order->notes) {
                    $lines[] = '--------------------------------';
                    $lines[] = '*Catatan:* '.$order->notes;
                }
                $lines[] = '================================';
                $lines[] = 'Terima kasih telah memesan!';
                $waText = implode("\n", $lines);
            } else {
                $waText = 'Halo Nucomu Cafe, saya ingin konfirmasi pesanan #'.$order->code.' atas nama '.$order->customer_name.'. Total: Rp '.number_format($order->total, 0, ',', '.').'.';
            }
            $waUrl = 'https://wa.me/'.$cleanWa.'?text='.rawurlencode($waText);
        }

        return view('public.order-confirmation', compact('order', 'whatsapp', 'waUrl', 'hideLiveTracking'));
    }

    public function track(Request $request)
    {
        $order = null;
        if ($request->filled('code')) {
            $order = Order::where('code', $request->code)->with('items')->first();
        }

        return view('public.track-order', compact('order'));
    }
}
