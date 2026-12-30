<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (! Schema::hasColumn('events', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('title');
            }
            if (! Schema::hasColumn('events', 'summary')) {
                $table->string('summary', 255)->nullable()->after('photo_path');
            }
            if (! Schema::hasColumn('events', 'description')) {
                $table->text('description')->nullable()->after('summary');
            }
            if (! Schema::hasColumn('events', 'external_registration_url')) {
                $table->string('external_registration_url', 500)->nullable()->after('description');
            }
            if (! Schema::hasColumn('events', 'is_published')) {
                $table->boolean('is_published')->default(true)->after('external_registration_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'photo_path',
                'summary',
                'description',
                'external_registration_url',
                'is_published',
            ]);
        });
    }
};