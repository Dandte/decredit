<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('datacredito_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credit_application_id')->constrained('credit_applications')->cascadeOnDelete();
            $table->enum('document_type', ['CC', 'CE']);
            $table->string('document_number', 20);
            $table->integer('score')->nullable();
            $table->enum('risk_level', ['bajo', 'medio', 'alto', 'muy_alto'])->nullable();
            $table->json('raw_response')->nullable();
            $table->timestamp('consulted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('datacredito_reports');
    }
};
