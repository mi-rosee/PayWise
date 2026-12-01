<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('attendance_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $t->date('work_date');
            $t->string('time_in', 5)->nullable();
            $t->string('time_out', 5)->nullable();
            $t->decimal('hours_worked', 5, 2)->default(0);
            $t->unsignedInteger('late_minutes')->default(0);
            $t->string('status')->default('Present'); // Present | Late | Absent | On Leave
            $t->timestamps();
            $t->unique(['employee_id', 'work_date']);
        });
    }

    public function down(): void { Schema::dropIfExists('attendance_logs'); }
};
