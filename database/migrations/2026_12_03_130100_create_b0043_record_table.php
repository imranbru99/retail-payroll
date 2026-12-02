<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0043_record', function (Blueprint $table) {
            $table->id();
            $table->string('pay_period');
            $table->string('worker_name');
            $table->decimal('hours_worked', 12, 2)->default(0);
            $table->decimal('deduction_amt', 12, 2)->default(0);
            $table->date('sold_on')->nullable();
            $table->string('priority_band');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0043_record');
    }
};
