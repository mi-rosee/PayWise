<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $t->string('leave_type');
            $t->date('start_date');
            $t->date('end_date');
            $t->decimal('days', 5, 1);
            $t->string('reason', 500)->nullable();
            $t->string('status')->default('Pending'); // Pending | Approved | Rejected
            $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('reviewed_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('leave_requests'); }
};
