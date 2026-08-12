<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('tourism', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 200);
            $table->string('slug', 220)->unique();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('description');
            $table->text('short_description', 500)->nullable();
            $table->enum('type', ['alam', 'budaya', 'kuliner', 'sejarah', 'religi', 'buatan'])->default('alam');
            $table->string('address', 255);
            $table->string('village', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('ticket_price', 100)->nullable();
            $table->string('opening_hours', 200)->nullable();
            $table->string('phone', 20)->nullable();
            $table->json('facilities')->nullable()->comment('Fasilitas yang tersedia');
            $table->json('activities')->nullable()->comment('Aktivitas yang bisa dilakukan');
            $table->string('thumbnail')->nullable();
            $table->json('gallery')->nullable();
            $table->enum('status', ['draft', 'active', 'closed'])->default('draft');
            $table->unsignedInteger('view_count')->default(0);
            $table->decimal('avg_rating', 2, 1)->default(0.0);
            $table->unsignedInteger('rating_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'category_id']);
            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tourism');
    }
};
