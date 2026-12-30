<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('counseling_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('service_type', 60); // Konseling Sebaya | PeerTalk | Psikolog
            $table->string('topic', 120);
            $table->text('message');
            $table->string('preferred_channel', 30)->default('chat'); // chat | online | offline
            $table->string('status', 30)->default('pending'); // pending | scheduled | completed | cancelled
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('library_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('module_slug', 100);
            $table->string('module_title');
            $table->string('category', 60)->default('Edukasi');
            $table->timestamp('visited_at')->useCurrent();
            $table->timestamps();

            $table->index(['user_id', 'visited_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_visits');
        Schema::dropIfExists('counseling_requests');
    }
};