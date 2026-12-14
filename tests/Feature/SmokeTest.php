<?php

namespace Tests\Feature;

use App\Models\CashCategory;
use App\Models\CashTransaction;
use App\Models\Complaint;
use App\Models\DuesType;
use App\Models\Fund;
use App\Models\Invoice;
use App\Models\News;
use App\Models\Payment;
use App\Models\PaymentItem;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (! User::exists()) {
            $this->markTestSkipped('Jalankan `php artisan db:seed` terlebih dahulu.');
        }
    }

    public function test_admin_pages()
    {
        $user = User::role('admin')->firstOrFail();

        $unit = Unit::firstOrFail();
        $fund = Fund::firstOrFail();
        $duesType = DuesType::firstOrFail();
        $invoice = Invoice::firstOrFail();
        $category = CashCategory::firstOrFail();
        $transaction = CashTransaction::whereNull('payment_id')->whereNull('reversal_of_id')->firstOrFail();
        $complaint = Complaint::firstOrFail();
        $news = News::firstOrFail();

        $uris = [
            '/apps/dashboard',
            '/apps/units',
            '/apps/units/create',
            "/apps/units/{$unit->id}/edit",
            '/apps/users',
            '/apps/users/create',
            "/apps/users/{$user->id}/edit",
            '/apps/funds',
            "/apps/funds/{$fund->id}/edit",
            '/apps/dues_types',
            '/apps/dues_types/create',
            "/apps/dues_types/{$duesType->id}/edit",
            '/apps/invoices',
            '/apps/invoices/create',
            "/apps/invoices/{$invoice->id}/edit",
            '/apps/cash_categories',
            '/apps/cash_categories/create',
            "/apps/cash_categories/{$category->id}/edit",
            '/apps/cash_transactions',
            '/apps/cash_transactions/create',
            "/apps/cash_transactions/{$transaction->id}/edit",
            '/apps/payments',
            '/apps/complaints',
            "/apps/complaints/{$complaint->id}",
            '/apps/news',
            '/apps/news/create',
            "/apps/news/{$news->id}/edit",
            "/apps/news/{$news->id}",
        ];

        foreach ($uris as $uri) {
            $this->actingAs($user)->get($uri)->assertStatus(200);
        }
    }

    public function test_bendahara_pages()
    {
        $user = User::role('bendahara_lingkungan')->firstOrFail();
        $news = News::firstOrFail();

        $uris = [
            '/apps/dashboard',
            '/apps/dues_types',
            '/apps/invoices',
            '/apps/invoices/create',
            '/apps/cash_categories',
            '/apps/cash_transactions',
            '/apps/cash_transactions/create',
            '/apps/payments',
            '/apps/complaints',
            '/apps/news',
            '/apps/news/create',
            "/apps/news/{$news->id}/edit",
        ];

        foreach ($uris as $uri) {
            $this->actingAs($user)->get($uri)->assertStatus(200);
        }
    }

    public function test_warga_pages()
    {
        $user = User::role('warga')->whereNotNull('unit_id')->firstOrFail();
        $news = News::where('status', 'published')->firstOrFail();
        $complaint = Complaint::where('user_id', $user->id)->first();

        $uris = [
            '/apps/dashboard',
            '/apps/payments',
            '/apps/payments/create',
            '/apps/complaints',
            '/apps/complaints/create',
            '/apps/news',
            "/apps/news/{$news->id}",
        ];

        if ($complaint) {
            $uris[] = "/apps/complaints/{$complaint->id}";
        }

        foreach ($uris as $uri) {
            $this->actingAs($user)->get($uri)->assertStatus(200);
        }
    }

    public function test_warga_cannot_access_master_data()
    {
        $user = User::role('warga')->whereNotNull('unit_id')->firstOrFail();

        $this->actingAs($user)->get('/apps/units')->assertStatus(403);
        $this->actingAs($user)->get('/apps/users')->assertStatus(403);
        $this->actingAs($user)->get('/apps/invoices')->assertStatus(403);
    }

    public function test_login_with_username()
    {
        $user = User::where('username', 'admin')->firstOrFail();

        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'password',
        ]);

        $response->assertRedirect('/apps/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_user_cannot_login()
    {
        User::where('username', 'admin')->firstOrFail()->update(['is_active' => false]);

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'password',
        ])->assertSessionHasErrors();

        $this->assertGuest();
    }

    public function test_generate_invoices()
    {
        $admin = User::role('admin')->firstOrFail();
        $duesType = DuesType::firstOrFail();
        $period = now()->addMonths(4)->format('Y-m');

        $before = Invoice::count();

        $this->actingAs($admin)->post('/apps/invoices', [
            'dues_type_id' => $duesType->id,
            'period' => $period,
            'unit_id' => null,
            'amount' => null,
            'note' => 'smoke test',
        ])->assertRedirect();

        $this->assertGreaterThan($before, Invoice::count());
    }

    public function test_verify_payment_creates_cash_transaction()
    {
        $warga = User::role('warga')->whereNotNull('unit_id')->firstOrFail();
        $invoice = Invoice::with('duesType')
            ->where('unit_id', $warga->unit_id)
            ->where('status', 'unpaid')
            ->firstOrFail();

        $payment = Payment::create([
            'unit_id' => $warga->unit_id,
            'fund_id' => $invoice->duesType->fund_id,
            'total' => $invoice->amount,
            'method' => 'cash',
            'status' => 'pending',
            'paid_at' => now(),
        ]);

        PaymentItem::create([
            'payment_id' => $payment->id,
            'invoice_id' => $invoice->id,
            'amount' => $invoice->amount,
        ]);

        $bendahara = User::role('bendahara_lingkungan')->firstOrFail();

        $this->actingAs($bendahara)
            ->post("/apps/payments/{$payment->id}/verify")
            ->assertRedirect();

        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'verified']);
        $this->assertDatabaseHas('invoices', ['id' => $invoice->id, 'status' => 'paid']);
        $this->assertDatabaseHas('cash_transactions', [
            'payment_id' => $payment->id,
            'type' => 'in',
        ]);
    }
}
