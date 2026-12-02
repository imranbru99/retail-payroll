<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPayrollParty extends Model
{
    protected $table = 'b0043_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'priority_band', 'handler_name'];

    protected $casts = [];
}
