<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPayrollDiary extends Model
{
    protected $table = 'b0043_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'attachment_ref', 'minutes_spent', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime'];
}
