<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no')->unique()->nullable();

            $table->foreignId('reporter_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reporter_name')->nullable();
            $table->string('contact_phone', 20)->nullable();

            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('barangay_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('office_id_current')->nullable()->constrained('offices')->nullOnDelete();

            $table->string('title');
            $table->text('description');

            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->string('address_text')->nullable();

            $table->unsignedTinyInteger('priority')->default(3);

            $table->enum('status', [
                'submitted','assigned','in_progress','resolved','closed','reopened','rejected'
            ])->default('submitted');

            $table->boolean('is_anonymous')->default(false);

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();

            $table->timestamps();

            $table->index(['status','priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
