<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name');
            $table->text('description')->nullable();

            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time')->nullable();

            $table->string('location');

            $table->decimal('price', 12, 2)->default(0);
            $table->unsignedInteger('quota');

            $table->string('poster')->nullable();
            $table->string('organizer');

            $table->enum('status', ['Draft', 'Published'])
                ->default('Draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
