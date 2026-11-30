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
        $hasGoogleId = Schema::hasColumn('users', 'google_id');
        $hasGoogleAvatar = Schema::hasColumn('users', 'google_avatar');

        Schema::table('users', function (Blueprint $table) use ($hasGoogleId, $hasGoogleAvatar): void {
            if (! $hasGoogleId) {
                $table->string('google_id')->nullable()->unique()->after('email');
            }

            if (! $hasGoogleAvatar) {
                $table->string('google_avatar')->nullable()->after('google_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $hasGoogleId = Schema::hasColumn('users', 'google_id');
        $hasGoogleAvatar = Schema::hasColumn('users', 'google_avatar');

        Schema::table('users', function (Blueprint $table) use ($hasGoogleId, $hasGoogleAvatar): void {
            $columnsToDrop = [];

            if ($hasGoogleId) {
                $columnsToDrop[] = 'google_id';
            }

            if ($hasGoogleAvatar) {
                $columnsToDrop[] = 'google_avatar';
            }

            if ($columnsToDrop !== []) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
