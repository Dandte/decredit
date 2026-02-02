<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('city')->nullable();
            $table->text('message')->nullable();
            $table->boolean('accepted_terms')->default(false);
            $table->boolean('accepted_data_usage')->default(false);
            $table->enum('status', ['new', 'contacted', 'converted', 'discarded'])->default('new');
            $table->text('notes')->nullable();
            $table->string('source')->default('welcome');
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
