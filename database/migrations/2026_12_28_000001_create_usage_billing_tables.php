<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('billing_settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('standard_collection_rate', 12, 5)->default(0.05000);
            $table->string('currency', 3)->default('USD');
            $table->unsignedSmallInteger('invoice_due_days')->default(7);
            $table->decimal('tax_rate_percent', 5, 2)->default(0.00);
            $table->decimal('default_max_outstanding_balance', 12, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        DB::table('billing_settings')->insert([
            'standard_collection_rate' => 0.05000,
            'currency' => 'USD',
            'invoice_due_days' => 7,
            'tax_rate_percent' => 0.00,
            'default_max_outstanding_balance' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::create('company_billing_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->unique()->constrained('companies')->cascadeOnDelete();
            $table->decimal('monthly_spending_limit', 12, 2)->nullable();
            $table->boolean('alert_threshold_80')->default(true);
            $table->boolean('alert_threshold_100')->default(true);
            $table->decimal('max_outstanding_balance', 12, 2)->nullable();
            $table->string('billing_status', 30)->default('active')->index(); // active, suspended
            $table->text('suspension_reason')->nullable();
            $table->timestamp('suspended_at')->nullable();
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('invoice_number', 50)->unique();
            $table->string('billing_period', 7)->index(); // YYYY-MM
            $table->date('period_start');
            $table->date('period_end');
            $table->unsignedInteger('total_collections')->default(0);
            $table->decimal('subtotal', 12, 2)->default(0.00);
            $table->decimal('tax_amount', 12, 2)->default(0.00);
            $table->decimal('total_amount', 12, 2)->default(0.00);
            $table->decimal('amount_paid', 12, 2)->default(0.00);
            $table->decimal('outstanding_balance', 12, 2)->default(0.00);
            $table->string('currency', 3)->default('USD');
            $table->string('status', 30)->default('draft')->index(); // draft, issued, partially_paid, paid, overdue, void
            $table->date('issue_date')->nullable();
            $table->date('due_date')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'billing_period']);
            $table->index(['status', 'due_date']);
        });

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->string('description');
            $table->unsignedInteger('quantity')->default(0);
            $table->decimal('unit_price', 12, 5)->default(0.00000);
            $table->decimal('line_total', 12, 2)->default(0.00);
            $table->timestamps();
        });

        Schema::create('usage_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('carrier_id')->constrained('carriers')->cascadeOnDelete();
            $table->foreignId('collection_job_id')->nullable()->constrained('scraping_jobs')->nullOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->string('usage_type', 40)->default('carrier_collection');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 5);
            $table->decimal('total_amount', 12, 5);
            $table->string('currency', 3)->default('USD');
            $table->string('billing_period', 7)->index(); // YYYY-MM
            $table->string('idempotency_key', 128)->unique();
            $table->string('status', 30)->default('unbilled')->index(); // unbilled, invoiced, void
            $table->timestamps();

            $table->index(['company_id', 'billing_period', 'status']);
            $table->index(['company_id', 'carrier_id']);
            $table->index(['company_id', 'user_id']);
            $table->index('created_at');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('payment_reference', 100);
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('payment_method', 50)->default('manual'); // manual, bank_transfer, ach, card, check
            $table->string('status', 30)->default('completed')->index(); // completed, pending, failed, refunded
            $table->date('payment_date');
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['company_id', 'payment_date']);
        });

        Schema::create('billing_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->string('adjustment_type', 30); // credit, refund, debit
            $table->decimal('amount', 12, 2);
            $table->text('reason');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['company_id', 'created_at']);
        });

        Schema::create('billing_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->string('notification_type', 60); // threshold_80, threshold_100, invoice_issued, invoice_overdue
            $table->string('billing_period', 7)->nullable();
            $table->string('status', 30)->default('sent');
            $table->string('title');
            $table->text('message');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'notification_type', 'billing_period'], 'billing_notif_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('billing_notifications');
        Schema::dropIfExists('billing_adjustments');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('usage_records');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('company_billing_settings');
        Schema::dropIfExists('billing_settings');
    }
};
