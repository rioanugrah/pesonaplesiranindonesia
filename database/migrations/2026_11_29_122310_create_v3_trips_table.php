<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tabel Destinations (Wilayah / Kategori Destinasi)
        Schema::create('v3_destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->string('region', 100)->nullable()->comment('Provinsi/Wilayah, misal: Jawa Timur, Bali, NTT');
            $table->text('description')->nullable();
            $table->string('thumbnail_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Tabel Tour Packages (Master Paket Wisata & Pricelist)
        Schema::create('v3_tour_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('v3_destination_id')
                ->constrained('v3_destinations')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('code', 30)->unique()->comment('Kode unik paket, misal: PKG-BRM-01');
            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->string('subtitle')->nullable();
            $table->enum('trip_type', ['open', 'private', 'honeymoon', 'corporate'])->default('open');
            $table->string('badge_label', 50)->nullable()->comment('Misal: Best Seller, Hemat & Populer');
            $table->boolean('is_popular')->default(false)->comment('1 = Highlight Dark Card / Terlaris');
            $table->string('duration_text', 80)->comment('Misal: 3 Hari 2 Malam, 1 Hari (00.00 - 12.00)');
            $table->unsignedSmallInteger('duration_days')->default(1);
            $table->string('meeting_point');
            $table->string('transport_info')->nullable();
            $table->decimal('original_price', 12, 2)->default(0.00)->comment('Harga sebelum diskon (coret)');
            $table->decimal('price', 12, 2)->comment('Harga jual utama per unit/pax');
            $table->string('price_unit', 50)->default('/ orang')->comment('Misal: / orang, / orang (Min. 4 Pax)');
            $table->unsignedInteger('min_pax')->default(1);
            $table->unsignedInteger('max_quota')->default(15);
            $table->string('schedule_note', 150)->nullable()->comment('Misal: Berangkat tiap Jumat & Sabtu');
            $table->decimal('rating_avg', 3, 2)->default(5.00);
            $table->unsignedInteger('review_count')->default(0);
            $table->string('cover_image_url')->nullable();
            $table->enum('status', ['active', 'draft', 'inactive'])->default('active');
            $table->timestamps();

            // Composite index untuk filter cepat di halaman pricelist
            $table->index(['trip_type', 'status'], 'idx_tour_packages_type_status');
        });

        // 3. Tabel Package Highlights (Spot Destinasi Unggulan per Paket)
        Schema::create('v3_package_highlights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('v3_tour_package_id')
                ->constrained('v3_tour_packages')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('spot_name', 100);
            $table->unsignedSmallInteger('sort_order')->default(0);
        });

        // 4. Tabel Package Facilities (Daftar Fasilitas Include & Exclude)
        Schema::create('v3_package_facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('v3_tour_package_id')
                ->constrained('v3_tour_packages')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->enum('type', ['include', 'exclude'])->default('include');
            $table->string('description');
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->index(['v3_tour_package_id', 'type'], 'idx_facilities_package_type');
        });

        // 5. Tabel Package Itineraries (Rundown / Jadwal Perjalanan per Paket)
        Schema::create('v3_package_itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('v3_tour_package_id')
                ->constrained('v3_tour_packages')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->unsignedSmallInteger('day_number')->default(1);
            $table->string('time_label', 80)->comment('Misal: 00.00 - 01.00 atau Hari 1');
            $table->text('activity_description');
            $table->unsignedSmallInteger('sort_order')->default(0);
        });

        // 6. Tabel Package Schedules (Jadwal Keberangkatan & Kuota Real-time)
        Schema::create('v3_package_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('v3_tour_package_id')
                ->constrained('v3_tour_packages')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->date('departure_date');
            $table->date('return_date');
            $table->unsignedInteger('quota_total')->default(15);
            $table->unsignedInteger('quota_booked')->default(0);
            $table->enum('status', ['open', 'full', 'ongoing', 'completed', 'cancelled'])->default('open');
            $table->timestamps();

            $table->index(['v3_tour_package_id', 'departure_date'], 'idx_schedules_package_date');
        });

        // 7. Tabel Bookings (Data Pemesanan / Reservasi Wisatawan)
        Schema::create('v3_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique()->comment('Misal: INV-20261129-001');

            // Nullable agar tetap mendukung pemesanan Custom Trip
            $table->foreignId('v3_tour_package_id')
                ->nullable()
                ->constrained('v3_tour_packages')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('v3_package_schedule_id')
                ->nullable()
                ->constrained('v3_package_schedules')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->string('customer_name', 150);
            $table->string('customer_phone', 30);
            $table->string('customer_email', 150)->nullable();
            $table->unsignedInteger('pax_count')->default(1);
            $table->date('departure_date');
            $table->decimal('unit_price', 12, 2)->default(0.00);
            $table->decimal('total_amount', 12, 2)->default(0.00);
            $table->decimal('paid_amount', 12, 2)->default(0.00);
            $table->enum('payment_status', ['unpaid', 'dp_50', 'paid', 'refunded', 'cancelled'])->default('unpaid');
            $table->enum('booking_status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
            $table->text('special_notes')->nullable()->comment('Request meeting point atau catatan khusus');
            $table->timestamps();

            $table->index(['payment_status', 'booking_status'], 'idx_bookings_status');
        });

        // 8. Tabel Booking Payments (Riwayat Pembayaran DP / Pelunasan)
        Schema::create('v3_booking_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('v3_booking_id')
                ->constrained('v3_bookings')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('payment_reference', 100)->nullable();
            $table->string('payment_method', 50)->comment('Transfer BCA, Mandiri, QRIS, Virtual Account');
            $table->enum('payment_type', ['dp', 'installment', 'full_payment'])->default('dp');
            $table->decimal('amount', 12, 2);
            $table->string('proof_image_url')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('v3_booking_payments');
        Schema::dropIfExists('v3_bookings');
        Schema::dropIfExists('v3_package_schedules');
        Schema::dropIfExists('v3_package_itineraries');
        Schema::dropIfExists('v3_package_facilities');
        Schema::dropIfExists('v3_package_highlights');
        Schema::dropIfExists('v3_tour_packages');
        Schema::dropIfExists('v3_destinations');
    }
};
