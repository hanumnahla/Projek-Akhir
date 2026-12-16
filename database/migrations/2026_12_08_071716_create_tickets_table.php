<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('registration_id')
                ->unique()
                ->constrained('registrations')
                ->cascadeOnDelete();

            $table->string('ticket_code')->unique();
            $table->string('qr_code')->nullable();

            $table->enum('ticket_status', [
                'Active',
                'Used',
                'Cancelled'
            ])->default('Active');

            $table->timestamp('issued_at')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
