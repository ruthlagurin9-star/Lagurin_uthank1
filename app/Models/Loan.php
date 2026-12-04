<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $fillable = [
        'debtor_id',
        'type',
        'terms',
        'principal',
    ];

    // A loan belongs to one debtor
    public function debtor(): BelongsTo
    {
        return $this->belongsTo(Debtor::class, 'debtor_id');
    }

    // A loan has many payment schedules
    public function paymentSchedules(): HasMany
    {
        return $this->hasMany(PaymentSchedule::class, 'loan_id');
    }

    // Calculate remaining balance
    public function getBalanceAttribute()
    {
        return $this->paymentSchedules()->sum('balance');
    }
}
