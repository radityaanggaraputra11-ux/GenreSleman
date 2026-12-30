<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (! Schema::hasColumn('products', 'sale_type')) {
                    $table->string('sale_type', 20)->default('ready')->after('price'); // ready | po
                }
                if (! Schema::hasColumn('products', 'po_start_at')) {
                    $table->timestamp('po_start_at')->nullable()->after('sale_type');
                }
                if (! Schema::hasColumn('products', 'po_end_at')) {
                    $table->timestamp('po_end_at')->nullable()->after('po_start_at');
                }
                if (! Schema::hasColumn('products', 'po_quota')) {
                    $table->unsignedInteger('po_quota')->nullable()->after('po_end_at');
                }
                if (! Schema::hasColumn('products', 'whatsapp_order_url')) {
                    $table->string('whatsapp_order_url', 500)->nullable()->after('po_quota');
                }
            });
        }

        if (! Schema::hasTable('organization_profiles')) {
            Schema::create('organization_profiles', function (Blueprint $table) {
                $table->id();
                $table->string('title', 180);
                $table->text('vision')->nullable();
                $table->text('mission')->nullable();
                $table->text('about_body')->nullable();
                $table->string('banner_path', 255)->nullable();
                $table->string('profile_pdf_url', 500)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('work_programs')) {
            Schema::create('work_programs', function (Blueprint $table) {
                $table->id();
                $table->string('title', 180);
                $table->string('slug', 200)->unique();
                $table->string('division', 100)->nullable();
                $table->string('summary', 300)->nullable();
                $table->text('description')->nullable();
                $table->string('photo_path', 255)->nullable();
                $table->boolean('is_published')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('team_members')) {
            Schema::create('team_members', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->string('division', 60); // BPH | PSDM | P3 | HUMAS_KERJASAMA | MEDIA_DATA
                $table->string('role_title', 120);
                $table->string('photo_path', 255)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('work_programs');
        Schema::dropIfExists('organization_profiles');

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                foreach (['sale_type', 'po_start_at', 'po_end_at', 'po_quota', 'whatsapp_order_url'] as $col) {
                    if (Schema::hasColumn('products', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};