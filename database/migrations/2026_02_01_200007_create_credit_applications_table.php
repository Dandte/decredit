<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_applications', function (Blueprint $table) {
            $table->id();
            $table->string('folio')->unique();
            $table->string('contract_number', 50)->nullable()->unique();
            $table->timestamp('contract_generated_at')->nullable();

            // Token fields
            $table->string('token', 64)->nullable()->unique();
            $table->timestamp('token_expires_at')->nullable();
            $table->timestamp('token_used_at')->nullable();

            // Relations
            $table->foreignId('client_id')->nullable()->constrained('clients')->cascadeOnDelete();
            $table->foreignId('advisor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('catalog_product_id')->nullable()->constrained('catalog_products');

            // Client details (from public form)
            $table->enum('document_type', ['CC', 'CE'])->nullable();
            $table->string('document_number', 20)->nullable();
            $table->string('client_phone', 20)->nullable();
            $table->string('client_email')->nullable();
            $table->string('client_name')->nullable();
            $table->string('client_last_name')->nullable();
            $table->text('client_address')->nullable();
            $table->string('client_city')->nullable();
            $table->string('client_state')->nullable();
            $table->enum('income_source', ['empleado', 'independiente', 'pensionado', 'otro'])->nullable();
            $table->decimal('monthly_income', 12, 2)->nullable();
            $table->decimal('monthly_expenses', 12, 2)->nullable();
            $table->timestamp('terms_accepted_at')->nullable();
            $table->timestamp('data_auth_accepted_at')->nullable();

            // Financial
            $table->decimal('device_price', 12, 2)->default(0);
            $table->decimal('down_payment', 12, 2)->default(0);
            $table->decimal('down_payment_min', 12, 2)->default(0);
            $table->decimal('financed_amount', 12, 2)->default(0);
            $table->unsignedTinyInteger('term_fortnights')->default(6);
            $table->decimal('biweekly_payment', 12, 2)->nullable();
            $table->decimal('interest_rate', 5, 2)->default(0);

            // Decision
            $table->enum('decision', ['pre_approved', 'in_review', 'rejected'])->nullable();
            $table->json('decision_details')->nullable();

            // Veriff identity verification
            $table->string('veriff_session_id')->nullable();
            $table->enum('veriff_status', ['pending', 'approved', 'declined', 'expired'])->nullable();
            $table->timestamp('veriff_verified_at')->nullable();
            $table->json('veriff_response')->nullable();

            // Device enrollment
            $table->string('device_imei', 15)->nullable();
            $table->enum('enrollment_status', ['pending', 'enrolled', 'failed'])->nullable();
            $table->json('enrollment_response')->nullable();
            $table->timestamp('enrolled_at')->nullable();

            // Steps
            $table->unsignedTinyInteger('current_step')->default(1);
            $table->unsignedTinyInteger('continuation_step')->default(0);

            // Status
            $table->enum('status', [
                'draft',
                'submitted',
                'in_review',
                'approved',
                'rejected',
                'active',
                'completed',
                'cancelled',
            ])->default('draft');
            $table->text('notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credit_applications');
    }
};
