<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPayrollRecord extends Model
{
    protected $table = 'b0043_record';

    protected $fillable = ['pay_period', 'worker_name', 'hours_worked', 'deduction_amt', 'sold_on', 'priority_band'];

    protected $casts = ['hours_worked' => 'decimal:2', 'deduction_amt' => 'decimal:2', 'sold_on' => 'date'];
}
