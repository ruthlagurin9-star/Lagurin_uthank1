<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_loans_with_debtor_details(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId, 'monthly');

        $response = $this->get(route('loans.index'));

        $response->assertOk()
            ->assertSeeText('Loans')
            ->assertSeeText('Reyes, Ana')
            ->assertSeeText('Dauis, Bohol')
            ->assertSeeText('Teacher')
            ->assertSeeText('₱30,000.00')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_guests_can_filter_loans_by_type(): void
    {
        $this->withoutVite();
        $monthlyDebtorId = $this->insertDebtor();
        $weeklyDebtorId = $this->insertDebtor('Bea', 'Santos');
        $this->insertLoan($monthlyDebtorId, 'monthly');
        $this->insertLoan($weeklyDebtorId, 'weekly');

        $this->get(route('loans.index', ['type' => 'weekly']))
            ->assertOk()
            ->assertSeeText('Santos, Bea')
            ->assertDontSeeText('Reyes, Ana');
    }

    public function test_guests_can_view_a_loan(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId, 'monthly');
        $this->insertPaymentSchedule($loanId, 1750);

        $this->get(route('loans.show', $loanId))
            ->assertOk()
            ->assertSeeText("Loan #{$loanId}")
            ->assertSeeText('Reyes, Ana')
            ->assertSeeText('₱1,750.00');
    }

    public function test_guests_see_an_empty_state_when_there_are_no_loans(): void
    {
        $this->withoutVite();

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('No loans to display.');
    }

    private function insertDebtor(string $firstName = 'Ana', string $lastName = 'Reyes'): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => $firstName,
            'lname' => $lastName,
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => strtolower($firstName).'@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function insertLoan(int $debtorId, string $type): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => $type,
            'terms' => 12,
            'principal' => $type === 'monthly' ? 12500 : 9000,
            'interest_rate' => 0.1,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'status' => 'approved',
            'release_date' => '2026-01-01',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function insertPaymentSchedule(int $loanId, int $balance): void
    {
        DB::table('payment_schedules')->insert([
            'loan_id' => $loanId,
            'date' => '2026-02-01',
            'payable' => 2000,
            'principal' => 1800,
            'interest' => 200,
            'balance' => $balance,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
