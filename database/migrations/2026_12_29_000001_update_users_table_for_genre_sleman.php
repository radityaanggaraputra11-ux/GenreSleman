<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'username')) {
                $table->string('username', 60)->unique()->after('name');
            }

            if (Schema::hasColumn('users', 'email')) {
                $table->string('email')->nullable()->change();
            } else {
                $table->string('email')->nullable()->unique()->after('username');
            }

            if (! Schema::hasColumn('users', 'whatsapp')) {
                $table->string('whatsapp', 25)->nullable()->after('email');
            }

            if (! Schema::hasColumn('users', 'birth_date')) {
                $table->date('birth_date')->nullable()->after('whatsapp');
            }

            if (! Schema::hasColumn('users', 'address')) {
                $table->text('address')->nullable()->after('birth_date');
            }

            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 30)->default(User::ROLE_UMUM)->after('password');
            }

            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = array_filter([
                'username',
                'whatsapp',
                'birth_date',
                'address',
                'role',
                'is_active',
            ], fn (string $col) => Schema::hasColumn('users', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};