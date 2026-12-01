<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payslips', function (Blueprint $t) {
            $t->id();
            $t->foreignId('payroll_period_id')->constrained()->cascadeOnDelete();
            $t->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $t->decimal('basic_pay', 12, 2)->default(0);
            $t->decimal('attendance_deduction', 12, 2)->default(0); // absences + lates
            $t->decimal('gross_pay', 12, 2)->default(0);            // basic - attendance deduction
            $t->decimal('sss', 12, 2)->default(0);
            $t->decimal('philhealth', 12, 2)->default(0);
            $t->decimal('pagibig', 12, 2)->default(0);
            $t->decimal('tax', 12, 2)->default(0);
            $t->decimal('total_deductions', 12, 2)->default(0);     // sss + philhealth + pagibig + tax
            $t->decimal('net_pay', 12, 2)->default(0);
            $t->string('status')->default('Computed');              // Computed | Generated | Sent
            $t->timestamp('sent_at')->nullable();
            $t->timestamps();
            $t->unique(['payroll_period_id', 'employee_id']);
        });
    }

    public function down(): void { Schema::dropIfExists('payslips'); }
};
