<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $t->string('employee_code')->unique();
            $t->string('department')->nullable();
            $t->string('position')->nullable();
            $t->string('employment_status')->default('Active'); // Active | Inactive
            $t->string('pay_cycle')->default('Semi-Monthly');   // Semi-Monthly | Monthly
            $t->decimal('monthly_salary', 12, 2)->default(0);
            $t->date('date_hired')->nullable();
            $t->string('sss_no')->nullable();
            $t->string('philhealth_no')->nullable();
            $t->string('pagibig_no')->nullable();
            $t->string('tin')->nullable();
            $t->string('bank_name')->nullable();
            $t->string('bank_account')->nullable();
            $t->decimal('vacation_balance', 5, 1)->default(10);
            $t->decimal('sick_balance', 5, 1)->default(7);
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('employees'); }
};
