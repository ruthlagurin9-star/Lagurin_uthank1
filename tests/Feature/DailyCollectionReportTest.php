<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DailyCollectionReportTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_report_only_shows_payments_received_on_the_selected_date_with_allocations(): void
    {
        $this->withoutVite();

        $virgilioLoan = $this->insertLoan($this->insertDebtor('Virgilio', 'Asotigue'));
        $rebeccaLoan = $this->insertLoan($this->insertDebtor('Rebecca', 'Malmis'));
        $otherLoan = $this->insertLoan($this->insertDebtor('Other', 'Debtor'));

        $augustSchedule = $this->insertSchedule($virgilioLoan, '2026-08-01', '1200.00', '0.00');
        $septemberSchedule = $this->insertSchedule($virgilioLoan, '2026-09-01', '1200.00', '0.00');
        $octoberSchedule = $this->insertSchedule($virgilioLoan, '2026-10-01', '1200.00', '600.00');
        $rebeccaSchedule = $this->insertSchedule($rebeccaLoan, '2026-10-01', '1200.00', '0.00');
        $otherSchedule = $this->insertSchedule($otherLoan, '2026-10-01', '500.00', '0.00');

        $virgilioPayment = $this->insertPayment(900001, '2026-08-03 09:10:00', 'Virgilio Asotigue', '3000.00');
        $this->insertAllocation($virgilioPayment, $augustSchedule, '1200.00');
        $this->insertAllocation($virgilioPayment, $septemberSchedule, '1200.00');
        $this->insertAllocation($virgilioPayment, $octoberSchedule, '600.00');

        $rebeccaPayment = $this->insertPayment(900002, '2026-08-03 10:12:00', 'Rebecca Malmis', '1200.00');
        $this->insertAllocation($rebeccaPayment, $rebeccaSchedule, '1200.00');

        $otherPayment = $this->insertPayment(900003, '2026-08-04 11:00:00', 'Other Debtor', '500.00');
        $this->insertAllocation($otherPayment, $otherSchedule, '500.00');

        $response = $this->get(route('reports.daily-collection', ['date' => '2026-08-03']));

        $response->assertOk()
            ->assertViewIs('reports.daily-collection')
            ->assertSeeText('The report only shows the payments received within the selected date.')
            ->assertSeeText('TIME')
            ->assertSeeText('DEBTOR NAME')
            ->assertSeeText('AMOUNT')
            ->assertSeeText('PAYMENT ALLOCATION')
            ->assertSeeText('9:10 AM')
            ->assertSeeText('VIRGILIO ASOTIGUE')
            ->assertSeeText('3,000.00')
            ->assertSeeText('Aug 2026')
            ->assertSeeText('Sep 2026')
            ->assertSeeText('Oct 2026')
            ->assertSeeText('1,200.00')
            ->assertSeeText('Bal: 0.00')
            ->assertSeeText('Bal: 600.00')
            ->assertSeeText('10:12 AM')
            ->assertSeeText('REBECCA MALMIS')
            ->assertDontSeeText('OTHER DEBTOR');
    }

    public function test_report_page_prompts_for_a_date_before_generating_results(): void
    {
        $this->withoutVite();

        $this->get(route('reports.daily-collection'))
            ->assertOk()
            ->assertSee('type="date"', false)
            ->assertSeeText('Generate Report')
            ->assertDontSeeText('No payments were received on this date.');
    }

    public function test_report_rejects_an_invalid_selected_date(): void
    {
        $this->get(route('reports.daily-collection', ['date' => 'not-a-date']))
            ->assertSessionHasErrors('date');
    }

    private function insertDebtor(string $firstName, string $lastName): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => $firstName,
            'lname' => $lastName,
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => strtolower($firstName).'.'.strtolower($lastName).'@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Reference Person',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId): int
    {
        return DB::table('loans')->insertGetId([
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
    }

    private function insertSchedule(int $loanId, string $date, string $payable, string $balance): int
    {
        return DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => $date,
            'payable' => $payable,
            'principal' => $payable,
            'interest' => '0.00',
            'balance' => $balance,
        ]);
    }

    private function insertPayment(int $receiptNumber, string $paidAt, string $payor, string $amount): int
    {
        return DB::table('payments')->insertGetId([
            'receipt_no' => $receiptNumber,
            'paid_at' => $paidAt,
            'method' => 'cash',
            'amount' => $amount,
            'payor' => $payor,
        ]);
    }

    private function insertAllocation(int $paymentId, int $scheduleId, string $amount): void
    {
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => $amount,
            'principal' => $amount,
            'interest' => '0.00',
        ]);
    }
}
