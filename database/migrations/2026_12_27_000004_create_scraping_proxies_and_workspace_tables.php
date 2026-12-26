<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proxy_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('host');
            $table->unsignedSmallInteger('port');
            $table->string('protocol', 10)->default('http'); // http, https, socks5
            $table->string('username')->nullable();
            $table->text('encrypted_password')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_tested_at')->nullable();
            $table->string('last_status', 20)->default('unknown'); // unknown, healthy, failed
            $table->text('last_error')->nullable();
            $table->unsignedInteger('success_count')->default(0);
            $table->unsignedInteger('failure_count')->default(0);
            $table->timestamps();
        });

        Schema::create('scraping_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('carrier_id')->nullable()->constrained('carriers')->nullOnDelete();
            $table->foreignId('snapshot_id')->nullable()->constrained('carrier_snapshots')->nullOnDelete();
            $table->string('search_type', 20); // usdot, mc_mx
            $table->string('search_query', 50);
            $table->boolean('is_refresh')->default(false);
            $table->string('status', 20)->default('pending')->index(); // pending, processing, completed, failed, cancelled
            $table->foreignId('proxy_id')->nullable()->constrained('proxy_settings')->nullOnDelete();
            $table->unsignedSmallInteger('attempts_count')->default(0);
            $table->string('error_code', 50)->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'created_at']);
        });

        Schema::create('scraping_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scraping_job_id')->nullable()->constrained('scraping_jobs')->cascadeOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('level', 20)->default('info'); // info, warning, error
            $table->string('event', 100);
            $table->text('message');
            $table->json('context')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('company_carriers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('carrier_id')->constrained('carriers')->cascadeOnDelete();
            $table->foreignId('saved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_saved')->default(true);
            $table->timestamp('last_viewed_at')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'carrier_id']);
            $table->index(['company_id', 'is_saved']);
        });

        Schema::create('carrier_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('color', 20)->default('#0d6efd');
            $table->timestamps();
        });

        Schema::create('carrier_list_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_list_id')->constrained('carrier_lists')->cascadeOnDelete();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('carrier_id')->constrained('carriers')->cascadeOnDelete();
            $table->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['carrier_list_id', 'carrier_id']);
            $table->index(['company_id', 'carrier_id']);
        });

        Schema::create('carrier_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('carrier_id')->constrained('carriers')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note');
            $table->timestamps();

            $table->index(['company_id', 'carrier_id']);
        });

        Schema::create('company_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('period_month', 7); // YYYY-MM
            $table->unsignedInteger('searches_count')->default(0);
            $table->unsignedInteger('successful_collections')->default(0);
            $table->unsignedInteger('failed_collections')->default(0);
            $table->unsignedInteger('refreshes_count')->default(0);
            $table->unsignedInteger('exports_count')->default(0);
            $table->timestamps();

            $table->unique(['company_id', 'period_month']);
        });

        Schema::create('export_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('format', 10)->default('xlsx'); // xlsx, csv
            $table->string('scope', 20)->default('filtered'); // single, selected, filtered, all
            $table->json('columns');
            $table->json('filters')->nullable();
            $table->unsignedInteger('row_count')->default(0);
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->string('status', 20)->default('pending')->index(); // pending, processing, completed, failed
            $table->text('error_message')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('export_jobs');
        Schema::dropIfExists('company_usages');
        Schema::dropIfExists('carrier_notes');
        Schema::dropIfExists('carrier_list_items');
        Schema::dropIfExists('carrier_lists');
        Schema::dropIfExists('company_carriers');
        Schema::dropIfExists('scraping_logs');
        Schema::dropIfExists('scraping_jobs');
        Schema::dropIfExists('proxy_settings');
    }
};
