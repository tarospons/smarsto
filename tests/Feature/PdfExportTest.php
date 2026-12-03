<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Member;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PdfExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_can_download_and_preview_sales_report_pdf(): void
    {
        $cashier = User::factory()->cashier()->create();
        $memberUser = User::factory()->create();
        $member = Member::query()->create([
            'user_id' => $memberUser->id,
            'member_type' => Member::TYPE_SISWA,
            'identity_number' => $memberUser->identifier,
            'full_name' => 'Ahmad Faiz',
            'department_or_class' => 'XII RPL 2',
        ]);

        $category = Category::factory()->create(['name' => 'Makanan Berat']);
        $menu = Menu::factory()->for($category)->create([
            'name' => 'Nasi Ayam Katsu',
            'price' => 18000,
        ]);

        $order = Order::query()->create([
            'order_number' => 'TRX-PDF-001',
            'queue_number' => 'A01',
            'order_source' => Order::SOURCE_POS,
            'customer_type' => Order::CUSTOMER_MEMBER,
            'member_id' => $member->id,
            'cashier_user_id' => $cashier->id,
            'pickup_time' => Order::PICKUP_ISTIRAHAT_1,
            'fulfillment_status' => Order::STATUS_SELESAI,
            'total_amount' => 36000,
        ]);

        OrderItem::query()->create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'price' => 18000,
            'quantity' => 2,
            'subtotal' => 36000,
        ]);

        Payment::query()->create([
            'order_id' => $order->id,
            'payment_method' => Payment::METHOD_TUNAI,
            'payment_status' => Payment::STATUS_PAID,
            'amount_due' => 36000,
            'cash_received' => 50000,
            'cash_change' => 14000,
            'paid_at' => now(),
        ]);

        $pageResponse = $this->actingAs($cashier)->get(route('reports.sales'));
        $pageResponse->assertOk();
        $pageResponse->assertSee('Ekspor PDF');
        $pageResponse->assertSee('Cetak Laporan');
        $pageResponse->assertDontSee('Ekspor CSV / Excel');

        $downloadResponse = $this->actingAs($cashier)->get(route('reports.sales.export', [
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
        ]));

        $downloadResponse->assertOk();
        $downloadResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('attachment;', (string) $downloadResponse->headers->get('content-disposition'));
        $this->assertStringContainsString('.pdf', (string) $downloadResponse->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', (string) $downloadResponse->getContent());

        $previewResponse = $this->actingAs($cashier)->get(route('reports.sales.export', [
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'preview' => 1,
        ]));

        $previewResponse->assertOk();
        $previewResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('inline;', (string) $previewResponse->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', (string) $previewResponse->getContent());
    }

    public function test_member_can_download_and_preview_own_receipt_pdf(): void
    {
        $memberUser = User::factory()->create();
        $member = Member::query()->create([
            'user_id' => $memberUser->id,
            'member_type' => Member::TYPE_SISWA,
            'identity_number' => $memberUser->identifier,
            'full_name' => 'Siti Aminah',
            'department_or_class' => 'XI TKJ 1',
        ]);

        $otherUser = User::factory()->create();
        Member::query()->create([
            'user_id' => $otherUser->id,
            'member_type' => Member::TYPE_SISWA,
            'identity_number' => $otherUser->identifier,
            'full_name' => 'Budi',
            'department_or_class' => 'X RPL 1',
        ]);

        $category = Category::factory()->create(['name' => 'Minuman Dingin']);
        $menu = Menu::factory()->for($category)->create([
            'name' => 'Es Teh Lemon',
            'price' => 5000,
        ]);

        $order = Order::query()->create([
            'order_number' => 'TRX-STRUK-001',
            'queue_number' => 'B02',
            'order_source' => Order::SOURCE_APP,
            'customer_type' => Order::CUSTOMER_MEMBER,
            'member_id' => $member->id,
            'pickup_time' => Order::PICKUP_ISTIRAHAT_2,
            'fulfillment_status' => Order::STATUS_MENUNGGU_ANTREAN,
            'total_amount' => 10000,
        ]);

        OrderItem::query()->create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'price' => 5000,
            'quantity' => 2,
            'item_notes' => 'Es sedikit',
            'subtotal' => 10000,
        ]);

        Payment::query()->create([
            'order_id' => $order->id,
            'payment_method' => Payment::METHOD_QRIS,
            'payment_status' => Payment::STATUS_PAID,
            'amount_due' => 10000,
            'paid_at' => now(),
        ]);

        $showResponse = $this->actingAs($memberUser)->get(route('orders.show', $order));
        $showResponse->assertOk();
        $showResponse->assertSee('Cetak Struk PDF');
        $showResponse->assertSee('Unduh Struk PDF');

        $downloadResponse = $this->actingAs($memberUser)->get(route('orders.pdf', $order));
        $downloadResponse->assertOk();
        $downloadResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('attachment;', (string) $downloadResponse->headers->get('content-disposition'));
        $this->assertStringContainsString('struk-smarsto-TRX-STRUK-001.pdf', (string) $downloadResponse->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', (string) $downloadResponse->getContent());

        $previewResponse = $this->actingAs($memberUser)->get(route('orders.pdf', ['order' => $order, 'preview' => 1]));
        $previewResponse->assertOk();
        $previewResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('inline;', (string) $previewResponse->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', (string) $previewResponse->getContent());

        $this->actingAs($otherUser)
            ->get(route('orders.pdf', $order))
            ->assertForbidden();

        $this->actingAs($memberUser)
            ->get(route('reports.sales.export'))
            ->assertRedirect(route('home'));
    }
}
