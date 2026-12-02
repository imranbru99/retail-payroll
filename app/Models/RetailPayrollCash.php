<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPayrollCash extends Model
{
    protected $table = 'b0043_cash';

    protected $fillable = ['money_title', 'payer_name', 'reference_code', 'receipt_sent', 'currency_code', 'late_fee'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
