<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('counseling_requests')) {
            return;
        }

        Schema::table('counseling_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('counseling_requests', 'mode')) {
                $table->string('mode', 32)->default('online')->after('user_id');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('counseling_requests')) {
            return;
        }

        Schema::table('counseling_requests', function (Blueprint $table) {
            if (Schema::hasColumn('counseling_requests', 'mode')) {
                $table->dropColumn('mode');
            }
        });
    }
};