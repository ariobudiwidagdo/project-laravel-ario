<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('umkm', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 200);
            $table->string('slug', 220)->unique();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('description');
            $table->text('short_description', 500)->nullable();
            $table->string('owner_name', 100)->nullable();
            $table->string('address', 255);
            $table->string('village', 100)->nullable()->comment('Desa/Kelurahan');
            $table->string('district', 100)->nullable()->comment('Kecamatan');
            $table->string('city', 100)->default('Kutai Timur');
            $table->string('phone', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('website', 200)->nullable();
            $table->string('facebook', 200)->nullable();
            $table->string('instagram', 200)->nullable();
            $table->string('tokopedia', 200)->nullable();
            $table->string('shopee', 200)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('thumbnail')->nullable();
            $table->json('gallery')->nullable();
            $table->string('price_range', 50)->nullable()->comment('Contoh: Rp 10.000 - Rp 100.000');
            $table->unsignedInteger('min_order')->nullable();
            $table->enum('status', ['draft', 'active', 'suspended', 'rejected'])->default('draft');
            $table->unsignedInteger('view_count')->default(0);
            $table->unsignedInteger('rating_count')->default(0);
            $table->decimal('avg_rating', 2, 1)->default(0.0);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'category_id']);
            $table->index(['district', 'status']);
            $table->index(['is_featured', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm');
    }
};
