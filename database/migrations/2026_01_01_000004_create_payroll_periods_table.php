<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payroll_periods', function (Blueprint $t) {
            $t->id();
            $t->date('start_date');
            $t->date('end_date');
            $t->string('status')->default('Draft'); // Draft | Processed | Locked
            $t->timestamp('processed_at')->nullable();
            $t->timestamps();
            $t->unique(['start_date', 'end_date']);
        });
    }

    public function down(): void { Schema::dropIfExists('payroll_periods'); }
};
