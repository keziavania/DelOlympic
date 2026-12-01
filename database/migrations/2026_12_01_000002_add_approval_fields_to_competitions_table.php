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
        Schema::table('competitions', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            $table->string('approval_status', 30)->default('disetujui')->after('status');
            $table->boolean('is_published')->default(true)->after('approval_status');
            $table->text('revision_notes')->nullable()->after('is_published');
            $table->foreignId('reviewed_by')->nullable()->after('revision_notes')->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            $table->string('juknis_path')->nullable()->after('guidebook_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('competitions', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropColumn([
                'approval_status',
                'is_published',
                'revision_notes',
                'reviewed_at',
                'juknis_path',
            ]);
        });
    }
};
