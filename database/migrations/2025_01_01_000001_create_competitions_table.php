<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('prize_name');
            $table->decimal('prize_value', 10, 2);
            $table->enum('category', ['tech', 'travel', 'cash', 'experience']);
            $table->decimal('ticket_price', 8, 2);
            $table->unsignedInteger('total_tickets');
            $table->unsignedInteger('tickets_sold')->default(0);
            $table->datetime('draw_date');
            $table->enum('status', ['active', 'drawn', 'cancelled'])->default('active');
            $table->foreignId('winner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('image_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competitions');
    }
};
