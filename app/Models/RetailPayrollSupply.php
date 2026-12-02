<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPayrollSupply extends Model
{
    protected $table = 'b0043_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'lead_days', 'contact_name', 'min_order'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
