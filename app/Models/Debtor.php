<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debtor extends Model
{
    protected $fillable = [
        'fname',
        'lname',
        'address',
        'phone',
        'credit_limit',
    ];

    // One debtor can have many loans
    public function loans()
    {
        return $this->hasMany(Loan::class, 'debtor_id');
    }
}
