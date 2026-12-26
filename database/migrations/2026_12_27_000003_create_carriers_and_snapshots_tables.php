<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carriers', function (Blueprint $table) {
            $table->id();
            $table->string('usdot_number', 20)->nullable()->unique();
            $table->string('mc_number', 30)->nullable()->index();
            $table->string('mx_number', 30)->nullable()->index();
            $table->string('ff_number', 30)->nullable();
            $table->string('legal_name')->nullable()->index();
            $table->string('dba_name')->nullable();
            $table->string('entity_type', 100)->nullable();
            $table->string('usdot_status', 100)->nullable()->index();
            $table->string('operating_authority_status', 150)->nullable();
            $table->text('physical_address')->nullable();
            $table->string('physical_state', 20)->nullable()->index();
            $table->text('mailing_address')->nullable();
            $table->string('phone', 50)->nullable();
            $table->unsignedInteger('power_units')->nullable()->index();
            $table->unsignedInteger('non_cmv_units')->nullable();
            $table->unsignedInteger('drivers')->nullable()->index();
            $table->string('safety_rating', 50)->nullable()->index();
            $table->timestamp('last_snapshot_at')->nullable();
            $table->unsignedBigInteger('latest_snapshot_id')->nullable();
            $table->timestamps();
        });

        Schema::create('carrier_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_id')->constrained('carriers')->cascadeOnDelete();
            $table->string('source_website', 50)->default('SAFER');
            $table->string('source_url', 500);
            $table->timestamp('retrieved_at')->index();
            $table->date('data_as_of_date')->nullable();
            $table->string('collection_status', 30)->default('success'); // success, partial, failed
            $table->string('parser_version', 20)->default('1.0.0');
            $table->string('response_hash', 64)->nullable();
            $table->longText('raw_html')->nullable();

            // Company Information
            $table->string('legal_name')->nullable();
            $table->string('dba_name')->nullable();
            $table->string('usdot_number', 20)->nullable();
            $table->string('entity_type', 100)->nullable();
            $table->string('usdot_status', 100)->nullable();
            $table->date('out_of_service_date')->nullable();
            $table->string('state_carrier_id', 100)->nullable();
            $table->date('mcs_150_form_date')->nullable();
            $table->unsignedBigInteger('mcs_150_mileage')->nullable();
            $table->unsignedSmallInteger('mcs_150_mileage_year')->nullable();
            $table->text('physical_address')->nullable();
            $table->text('mailing_address')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('duns_number', 50)->nullable();
            $table->unsignedInteger('power_units')->nullable();
            $table->unsignedInteger('non_cmv_units')->nullable();
            $table->unsignedInteger('drivers')->nullable();

            // Operating Authority
            $table->string('operating_authority_status', 150)->nullable();
            $table->string('mc_number', 30)->nullable();
            $table->string('mx_number', 30)->nullable();
            $table->string('ff_number', 30)->nullable();
            $table->string('authority_classification', 150)->nullable();
            $table->string('authority_status', 100)->nullable();

            // Structured JSON payloads for classifications, inspections, crashes, safety rating, diff
            $table->json('operation_classifications')->nullable();
            $table->json('carrier_operations')->nullable();
            $table->json('cargo_classifications')->nullable();
            $table->json('us_inspections')->nullable();
            $table->json('us_crashes')->nullable();
            $table->json('canadian_inspections')->nullable();
            $table->json('canadian_crashes')->nullable();
            $table->json('safety_rating_data')->nullable();
            $table->json('diff_from_previous')->nullable();
            $table->timestamps();

            $table->index(['carrier_id', 'retrieved_at']);
        });

        Schema::create('carrier_authorities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_snapshot_id')->constrained('carrier_snapshots')->cascadeOnDelete();
            $table->string('authority_type', 20); // MC, MX, FF
            $table->string('authority_number', 30);
            $table->string('classification', 150)->nullable();
            $table->string('status', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('carrier_operations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_snapshot_id')->constrained('carrier_snapshots')->cascadeOnDelete();
            $table->string('category', 30); // operation_classification, carrier_operation
            $table->string('name', 100);
            $table->boolean('is_selected')->default(false);
            $table->timestamps();
        });

        Schema::create('carrier_cargo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_snapshot_id')->constrained('carrier_snapshots')->cascadeOnDelete();
            $table->string('cargo_type', 100);
            $table->boolean('is_selected')->default(false);
            $table->timestamps();
        });

        Schema::create('carrier_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_snapshot_id')->constrained('carrier_snapshots')->cascadeOnDelete();
            $table->string('country', 10)->default('US'); // US, CA
            $table->unsignedInteger('total_inspections')->nullable();
            $table->unsignedInteger('vehicle_inspections')->nullable();
            $table->unsignedInteger('driver_inspections')->nullable();
            $table->unsignedInteger('hazmat_inspections')->nullable();
            $table->unsignedInteger('iep_inspections')->nullable();
            $table->unsignedInteger('vehicle_oos')->nullable();
            $table->unsignedInteger('driver_oos')->nullable();
            $table->unsignedInteger('hazmat_oos')->nullable();
            $table->decimal('vehicle_oos_pct', 6, 2)->nullable();
            $table->decimal('driver_oos_pct', 6, 2)->nullable();
            $table->decimal('hazmat_oos_pct', 6, 2)->nullable();
            $table->decimal('national_vehicle_oos_pct', 6, 2)->nullable();
            $table->decimal('national_driver_oos_pct', 6, 2)->nullable();
            $table->decimal('national_hazmat_oos_pct', 6, 2)->nullable();
            $table->date('reference_date')->nullable();
            $table->timestamps();
        });

        Schema::create('carrier_crashes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_snapshot_id')->constrained('carrier_snapshots')->cascadeOnDelete();
            $table->string('country', 10)->default('US'); // US, CA
            $table->unsignedInteger('fatal')->nullable();
            $table->unsignedInteger('injury')->nullable();
            $table->unsignedInteger('tow')->nullable();
            $table->unsignedInteger('total')->nullable();
            $table->timestamps();
        });

        Schema::create('carrier_safety_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_snapshot_id')->constrained('carrier_snapshots')->cascadeOnDelete();
            $table->string('rating', 50)->nullable();
            $table->date('rating_date')->nullable();
            $table->date('review_date')->nullable();
            $table->string('review_type', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrier_safety_ratings');
        Schema::dropIfExists('carrier_crashes');
        Schema::dropIfExists('carrier_inspections');
        Schema::dropIfExists('carrier_cargo');
        Schema::dropIfExists('carrier_operations');
        Schema::dropIfExists('carrier_authorities');
        Schema::dropIfExists('carrier_snapshots');
        Schema::dropIfExists('carriers');
    }
};
