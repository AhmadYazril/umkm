<?php

namespace Tests\Unit\Support;

use App\Models\Order;
use App\Support\TransactionReportPdfGenerator;
use Carbon\Carbon;
use Tests\TestCase;

class TransactionReportPdfGeneratorTest extends TestCase
{
    public function test_generate_produces_valid_pdf_with_empty_orders(): void
    {
        $pdf = TransactionReportPdfGenerator::generate(
            meta: [
                'cafe_name' => 'Nucomu Cafe',
                'period_label' => 'Harian',
                'date_range_label' => '08/12/2026',
                'printed_at' => '08/12/2026 10:00',
                'filter_label' => 'Semua Transaksi',
            ],
            summary: [
                'total_orders' => 0,
                'completed_orders' => 0,
                'cancelled_orders' => 0,
                'paid_revenue' => 0,
                'paid_or_completed_count' => 0,
                'gross_revenue' => 0,
                'subtotal_menu' => 0,
                'cash_count' => 0,
                'qris_count' => 0,
                'dine_in_count' => 0,
                'zendo_count' => 0,
                'grab_count' => 0,
            ],
            orders: collect(),
        );

        $this->assertStringStartsWith('%PDF-1.4', $pdf);
        $this->assertStringEndsWith('%%EOF', $pdf);
        $this->assertStringContainsString('Tidak ada data transaksi', $pdf);
    }

    public function test_generate_creates_multipage_pdf_with_daily_breakdown_and_escaped_text(): void
    {
        $orders = collect();
        for ($i = 1; $i <= 45; $i++) {
            $order = new Order([
                'code' => 'NCM-20261208-'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'customer_name' => $i === 1 ? 'Budi (VIP) \\ Test' : 'Pelanggan '.$i,
                'order_type' => $i % 2 === 0 ? 'take_away' : 'dine_in',
                'order_channel' => Order::CHANNEL_DIRECT,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'status' => $i === 2 ? 'cancelled' : 'completed',
                'total' => 25000,
            ]);
            $order->created_at = Carbon::parse('2026-12-08 10:00:00');
            $orders->push($order);
        }

        $dailyBreakdown = [
            [
                'date_label' => '07/12/2026',
                'orders_count' => 20,
                'paid_count' => 19,
                'paid_revenue' => 475000,
                'gross_revenue' => 475000,
            ],
            [
                'date_label' => '08/12/2026',
                'orders_count' => 25,
                'paid_count' => 24,
                'paid_revenue' => 600000,
                'gross_revenue' => 600000,
            ],
        ];

        $pdf = TransactionReportPdfGenerator::generate(
            meta: [
                'cafe_name' => 'Nucomu Cafe',
                'period_label' => 'Mingguan',
                'date_range_label' => '01/12/2026 - 08/12/2026',
                'printed_at' => '08/12/2026 10:30',
                'filter_label' => 'Semua Transaksi',
            ],
            summary: [
                'total_orders' => 45,
                'completed_orders' => 44,
                'cancelled_orders' => 1,
                'paid_revenue' => 1075000,
                'paid_or_completed_count' => 43,
                'gross_revenue' => 1075000,
                'subtotal_menu' => 1075000,
                'cash_count' => 10,
                'qris_count' => 35,
                'dine_in_count' => 45,
                'zendo_count' => 0,
                'grab_count' => 0,
            ],
            orders: $orders,
            dailyBreakdown: $dailyBreakdown,
        );

        $this->assertStringStartsWith('%PDF-1.4', $pdf);
        $this->assertStringEndsWith('%%EOF', $pdf);
        $this->assertStringContainsString('RINGKASAN REKAPITULASI PER TANGGAL', $pdf);
        $this->assertStringContainsString('Budi \\(VIP\\) \\\\ Test', $pdf);
        $this->assertStringContainsString('Halaman 2 dari', $pdf);
    }
}
