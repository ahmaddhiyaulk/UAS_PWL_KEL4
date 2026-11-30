<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BookstorePaymentTest extends TestCase
{
    use RefreshDatabase;

    private function seedBook(int $stock = 10): Book
    {
        $cat = Category::create(['name' => 'Novel']);

        return Book::create([
            'code' => 'BK0001',
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'publisher' => 'Bentang',
            'year' => 2008,
            'category_id' => $cat->id,
            'buy_price' => 50000,
            'sell_price' => 80000,
            'stock' => $stock,
        ]);
    }

    public function test_unnecessary_mahasiswa_route_is_removed(): void
    {
        $this->get('/mahasiswa')->assertStatus(404);
    }

    public function test_catalog_and_book_detail_are_accessible(): void
    {
        $book = $this->seedBook();

        $this->get('/')->assertStatus(200)->assertSee('Laskar Pelangi');
        $this->get(route('catalog.show', $book))->assertStatus(200)->assertSee('Andrea Hirata');
    }

    public function test_buyer_checkout_and_sandbox_payment_simulator_flow(): void
    {
        $book = $this->seedBook(10);
        $buyer = User::create([
            'name' => 'Pembeli Uji',
            'email' => 'pembeli@test.local',
            'password' => 'password',
            'role' => 'pembeli', 'is_active' => true,
        ]);

        $this->actingAs($buyer)
            ->post(route('cart.add', $book), ['qty' => 2])
            ->assertRedirect(route('cart.index'));

        $response = $this->actingAs($buyer)
            ->post(route('checkout.store'), ['pickup_method' => 'ambil_sendiri']);

        $trx = Transaction::firstOrFail();
        $response->assertRedirect(route('payment.show', $trx));
        $this->assertEquals('pending', $trx->payment_status);
        $this->assertEquals(8, $book->fresh()->stock);

        $this->actingAs($buyer)
            ->get(route('payment.show', $trx))
            ->assertStatus(200)
            ->assertSee($trx->invoice_no);

        $this->actingAs($buyer)
            ->post(route('payment.simulate', $trx), [
                'action' => 'success',
                'channel' => 'bca',
            ])
            ->assertRedirect(route('nota.show', $trx));

        $trx->refresh();
        $this->assertEquals('paid', $trx->payment_status);
        $this->assertEquals('diproses', $trx->order_status);
        $this->assertEquals('bank_transfer (BCA)', $trx->payment_detail);
        $this->assertEquals(160000, $trx->paid_amount);
    }

    public function test_failed_payment_restores_book_stock(): void
    {
        $book = $this->seedBook(10);
        $buyer = User::create([
            'name' => 'Pembeli Uji',
            'email' => 'pembeli2@test.local',
            'password' => 'password',
            'role' => 'pembeli', 'is_active' => true,
        ]);

        $this->actingAs($buyer)->post(route('cart.add', $book), ['qty' => 3]);
        $this->actingAs($buyer)->post(route('checkout.store'), ['pickup_method' => 'ambil_sendiri']);

        $trx = Transaction::firstOrFail();
        $this->assertEquals(7, $book->fresh()->stock);

        $this->actingAs($buyer)
            ->post(route('payment.simulate', $trx), [
                'action' => 'failed',
                'channel' => 'bri',
            ])
            ->assertRedirect(route('nota.show', $trx));

        $trx->refresh();
        $this->assertEquals('failed', $trx->payment_status);
        $this->assertEquals('dibatalkan', $trx->order_status);
        $this->assertEquals(10, $book->fresh()->stock);
    }

    public function test_checkout_only_allows_in_store_pickup(): void
    {
        $book = $this->seedBook(10);
        $buyer = User::create([
            'name' => 'Pembeli Uji',
            'email' => 'pickup@test.local',
            'password' => 'password',
            'role' => 'pembeli', 'is_active' => true,
        ]);

        $this->actingAs($buyer)->post(route('cart.add', $book), ['qty' => 1]);
        $this->actingAs($buyer)
            ->post(route('checkout.store'), ['pickup_method' => 'kurir'])
            ->assertSessionHasErrors('pickup_method');

        $this->assertEquals(0, Transaction::count());
    }

    public function test_midtrans_snap_and_webhook_notification_flow(): void
    {
        config([
            'midtrans.server_key' => 'SB-Mid-server-testkey',
            'midtrans.client_key' => 'SB-Mid-client-testkey',
        ]);

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-123',
            ], 201),
        ]);

        $book = $this->seedBook(5);
        $buyer = User::create([
            'name' => 'Pembeli Midtrans',
            'email' => 'midtrans@test.local',
            'password' => 'password',
            'role' => 'pembeli', 'is_active' => true,
        ]);

        $this->actingAs($buyer)->post(route('cart.add', $book), ['qty' => 1]);
        $this->actingAs($buyer)->post(route('checkout.store'), ['pickup_method' => 'ambil_sendiri']);

        $trx = Transaction::firstOrFail();

        $this->actingAs($buyer)
            ->get(route('payment.show', $trx))
            ->assertStatus(200)
            ->assertSee('snap-token-123');

        // Invalid signature must be rejected
        $this->postJson(route('payment.notification'), [
            'order_id' => $trx->invoice_no,
            'status_code' => '200',
            'gross_amount' => '80000.00',
            'signature_key' => 'invalid',
            'transaction_status' => 'settlement',
        ])->assertStatus(403);

        // Valid signature must mark transaction as paid
        $sig = hash('sha512', $trx->invoice_no.'200'.'80000.00'.'SB-Mid-server-testkey');
        $this->postJson(route('payment.notification'), [
            'order_id' => $trx->invoice_no,
            'status_code' => '200',
            'gross_amount' => '80000.00',
            'signature_key' => $sig,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => 'bank_transfer',
            'va_numbers' => [['bank' => 'bca', 'va_number' => '123456']],
        ])->assertStatus(200);

        $trx->refresh();
        $this->assertEquals('paid', $trx->payment_status);
        $this->assertEquals('bank_transfer (BCA)', $trx->payment_detail);
    }

    public function test_kasir_pos_cash_and_gateway_and_admin_reports(): void
    {
        $book = $this->seedBook(10);
        $admin = User::create([
            'name' => 'Admin Uji',
            'email' => 'admin@test.local',
            'password' => 'password',
            'role' => 'admin', 'is_active' => true,
        ]);
        $kasir = User::create([
            'name' => 'Kasir Uji',
            'email' => 'kasir@test.local',
            'password' => 'password',
            'role' => 'kasir', 'is_active' => true,
        ]);

        // Kasir cash transaction
        $this->actingAs($kasir)->post(route('kasir.pos.add'), ['book_id' => $book->id, 'qty' => 1]);
        $this->actingAs($kasir)->post(route('kasir.pos.checkout'), [
            'payment_method' => 'cash',
            'paid_amount' => 100000,
            'customer_name' => 'Pelanggan Kasir',
        ])->assertRedirect();

        $this->assertEquals(9, $book->fresh()->stock);

        // Kasir payment gateway transaction
        $this->actingAs($kasir)->post(route('kasir.pos.add'), ['book_id' => $book->id, 'qty' => 1]);
        $res = $this->actingAs($kasir)->post(route('kasir.pos.checkout'), [
            'payment_method' => 'midtrans',
            'customer_name' => 'Pelanggan Transfer',
        ]);
        $gwTrx = Transaction::latest('id')->firstOrFail();
        $res->assertRedirect(route('payment.show', $gwTrx));

        // Admin reports including Excel and PDF
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.reports.excel'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.reports.pdf'))->assertStatus(200);
    }

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'email' => 'a@test.local', 'password' => 'password', 'role' => 'admin', 'is_active' => true]);
    }

    private function bookPayload(int $categoryId, string $title): array
    {
        return ['title' => $title, 'author' => 'Penulis', 'category_id' => $categoryId, 'buy_price' => 1000, 'sell_price' => 2000, 'stock' => 5];
    }

    public function test_book_code_is_generated_from_category_and_reuses_deleted_numbers(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Agama'])->assertRedirect();
        $cat = Category::firstWhere('name', 'Agama');
        $this->assertEquals('AGM', $cat->code_prefix);

        foreach (range(1, 5) as $i) {
            $this->actingAs($admin)->post(route('admin.books.store'), $this->bookPayload($cat->id, "Buku $i"))->assertRedirect();
        }
        $this->assertEquals(['AGM-001', 'AGM-002', 'AGM-003', 'AGM-004', 'AGM-005'], Book::orderBy('id')->pluck('code')->all());

        Book::where('code', 'AGM-002')->first()->delete();
        $this->actingAs($admin)->post(route('admin.books.store'), $this->bookPayload($cat->id, 'Buku Baru'))->assertRedirect();
        $this->assertEquals('AGM-002', Book::firstWhere('title', 'Buku Baru')->code);

        // admin tidak bisa memaksa kode lewat request
        $this->actingAs($admin)->post(route('admin.books.store'), $this->bookPayload($cat->id, 'Buku Enam') + ['code' => 'XXX-999']);
        $this->assertEquals('AGM-006', Book::firstWhere('title', 'Buku Enam')->code);

        $this->actingAs($admin)->getJson(route('admin.books.next-code', ['category_id' => $cat->id]))->assertJson(['code' => 'AGM-007']);
    }

    public function test_category_prefixes_are_unique(): void
    {
        $this->assertEquals('AGM', Category::create(['name' => 'Agama', 'code_prefix' => Category::makePrefix('Agama')])->code_prefix);
        $second = Category::makePrefix('Agamaa');
        $this->assertNotEquals('AGM', $second);
    }

    public function test_cover_is_served_and_catalog_search_messages(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Storage::disk('public')->put('covers/abc.jpg', 'x');
        $book = $this->seedBook();
        $book->update(['cover' => 'covers/abc.jpg']);

        $this->assertEquals('/sampul/abc.jpg', $book->fresh()->cover_url);
        $this->get('/sampul/abc.jpg')->assertOk();
        $this->get('/sampul/nope.jpg')->assertNotFound();

        $this->get('/')->assertOk()->assertDontSee('Buku tidak ditemukan')->assertSee('Ruang Banner Promosi')->assertSee('Hubungi Kami')->assertSee('wa.me');
        $this->get('/?q=zzzz')->assertOk()->assertSee('Buku tidak ditemukan')->assertSee('Ruang Banner Promosi');
    }

    public function test_empty_catalog_shows_no_not_found_and_pembeli_lands_on_catalog(): void
    {
        $this->get('/')->assertOk()->assertDontSee('Buku tidak ditemukan');

        User::create(['name' => 'P', 'email' => 'p@test.local', 'password' => 'password', 'role' => 'pembeli', 'is_active' => true]);
        $this->post('/login', ['email' => 'p@test.local', 'password' => 'password'])->assertRedirect(route('catalog.index'));
    }

    public function test_best_sellers_last_30_days(): void
    {
        $book = $this->seedBook(10);
        $trx = Transaction::create(['invoice_no' => 'INV-T1', 'channel' => 'kasir', 'total' => 160000, 'payment_status' => 'paid', 'order_status' => 'selesai', 'paid_at' => now()->subDays(3)]);
        $trx->items()->create(['book_id' => $book->id, 'title' => $book->title, 'price' => 80000, 'qty' => 2, 'subtotal' => 160000]);

        $this->get('/')->assertOk()->assertSee('Buku Terlaris')->assertSee('Terjual 2');

        $trx->update(['paid_at' => now()->subDays(45)]);
        $this->get('/')->assertDontSee('Buku Terlaris');
    }
}
