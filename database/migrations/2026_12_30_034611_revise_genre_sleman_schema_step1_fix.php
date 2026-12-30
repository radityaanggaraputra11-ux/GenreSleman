<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Berita Acara
        if (!Schema::hasTable('berita_acaras')) {
            Schema::create('berita_acaras', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->nullable()->index();
                $table->text('summary')->nullable();
                $table->longText('content')->nullable();
                $table->string('photo_path')->nullable();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }

        // 2. Pengajuan Layanan Konseling (Langkah 7)
        if (!Schema::hasTable('counselings')) {
            Schema::create('counselings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('requester_name')->nullable();
                $table->string('contact')->nullable();
                $table->string('mode', 32)->default('online'); // online / offline
                $table->string('topic')->nullable();
                $table->text('notes')->nullable();
                $table->string('status', 32)->default('pending'); // pending / scheduled / done
                $table->text('counselor_notes')->nullable();
                $table->timestamps();
            });
        }

        // 3. Materi "Kenali Lebih Dekat" (Langkah 8)
        if (!Schema::hasTable('kenali_items')) {
            Schema::create('kenali_items', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('category')->nullable();
                $table->text('summary')->nullable();
                $table->longText('body')->nullable();
                $table->string('photo_path')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 4. Pastikan kolom inti di events & products aman
        if (Schema::hasTable('events')) {
            Schema::table('events', function (Blueprint $table) {
                if (!Schema::hasColumn('events', 'photo_path')) {
                    $table->string('photo_path')->nullable();
                }
                if (!Schema::hasColumn('events', 'external_registration_url')) {
                    $table->string('external_registration_url', 2048)->nullable();
                }
            });
        }

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'image_path')) {
                    $table->string('image_path')->nullable();
                }
                if (!Schema::hasColumn('products', 'whatsapp_order_url')) {
                    $table->string('whatsapp_order_url', 2048)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kenali_items');
        Schema::dropIfExists('counselings');
        // Sengaja tidak drop berita_acaras agar arsip tidak hilang
    }
};