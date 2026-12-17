<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DebtorControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_debtors_and_find_the_view_link(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $this->insertPaymentAllocation($debtorId);

        $response = $this->get(route('debtors.index'));

        $response->assertOk()
            ->assertSeeText('ANA REYES')
            ->assertSeeText('TIME')
            ->assertSeeText('AMOUNT OF CREDIT')
            ->assertSeeText('PAYMENT ALLOCATION')
            ->assertSeeText('9:10 AM')
            ->assertSeeText('₱30,000.00')
            ->assertSeeText('Aug 2026 1,200.00 Bal: 600.00')
            ->assertSee(route('debtors.show', $debtorId))
            ->assertDontSeeText('Location')
            ->assertDontSeeText('Occupation');
    }

    public function test_guests_see_an_empty_state_when_there_are_no_debtors(): void
    {
        $this->withoutVite();

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSeeText('No debtors to display.');
    }

    public function test_guests_can_open_the_blank_debtor_page(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $response = $this->get(route('debtors.show', $debtorId));

        $response->assertOk()
            ->assertViewIs('debtors.show')
            ->assertDontSeeText('Ana Reyes');
    }

    public function test_guests_can_open_the_create_debtor_form(): void
    {
        $this->withoutVite();

        $this->get(route('debtors.create'))
            ->assertOk()
            ->assertSeeText('Create Debtor')
            ->assertSee('name="fname"', false);
    }

    public function test_valid_payload_creates_a_debtor_and_redirects_to_the_directory(): void
    {
        $this->withoutVite();

        $payload = [
            'fname' => 'Mara',
            'lname' => 'Santos',
            'barangay' => 'San Jose',
            'town' => 'Tagbilaran',
            'province' => 'Bohol',
            'email' => 'mara@example.test',
            'cell_no' => '09123456789',
            'reference' => 'Jose Santos',
            'reference_no' => '09987654321',
            'occupation' => 'Accountant',
            'credit_limit' => '25000.50',
        ];

        $this->post(route('debtors.store'), $payload)
            ->assertRedirect(route('debtors.index'))
            ->assertSessionHas('success', 'Debtor created successfully.');

        $this->assertDatabaseHas('debtors', [
            'fname' => 'Mara',
            'lname' => 'Santos',
            'email' => 'mara@example.test',
            'credit_limit' => '25000.50',
        ]);
    }

    public function test_empty_payload_returns_validation_errors_for_required_fields(): void
    {
        $this->from(route('debtors.create'))
            ->post(route('debtors.store'), [])
            ->assertRedirect(route('debtors.create'))
            ->assertSessionHasErrors([
                'fname',
                'lname',
                'barangay',
                'town',
                'province',
                'email',
                'cell_no',
                'reference',
                'reference_no',
                'occupation',
                'credit_limit',
            ]);

        $this->assertDatabaseCount('debtors', 0);
    }

    public function test_the_view_page_returns_not_found_for_a_missing_debtor(): void
    {
        $this->get(route('debtors.show', 1))->assertNotFound();
    }

    private function insertDebtor(): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertPaymentAllocation(int $debtorId): void
    {
        $loanId = DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => 10000,
            'terms' => 12,
            'interest_rate' => 0,
            'start_date' => '2026-08-01',
            'end_date' => '2027-07-01',
            'status' => 'approved',
            'release_date' => '2026-08-01',
        ]);
        $scheduleId = DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => '2026-08-01',
            'payable' => '1200.00',
            'principal' => '1200.00',
            'interest' => '0.00',
            'balance' => '600.00',
        ]);
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 900001,
            'paid_at' => '2026-08-03 09:10:00',
            'method' => 'cash',
            'amount' => '1200.00',
            'payor' => 'Ana Reyes',
        ]);

        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => '1200.00',
            'principal' => '1200.00',
            'interest' => '0.00',
        ]);
    }
}
