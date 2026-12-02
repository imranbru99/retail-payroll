<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPayrollCrew extends Model
{
    protected $table = 'b0043_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'hours_week', 'active_crew', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
