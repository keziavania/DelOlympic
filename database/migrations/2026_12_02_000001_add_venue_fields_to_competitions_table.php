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
        $hasVenueName = Schema::hasColumn('competitions', 'venue_name');
        $hasVenueAddress = Schema::hasColumn('competitions', 'venue_address');
        $hasMapsQuery = Schema::hasColumn('competitions', 'maps_query');

        Schema::table('competitions', function (Blueprint $table) use ($hasVenueName, $hasVenueAddress, $hasMapsQuery): void {
            if (! $hasVenueName) {
                $table->string('venue_name', 180)->nullable()->after('exam_link');
            }

            if (! $hasVenueAddress) {
                $table->string('venue_address', 255)->nullable()->after('venue_name');
            }

            if (! $hasMapsQuery) {
                $table->string('maps_query', 255)->nullable()->after('venue_address');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('competitions', function (Blueprint $table): void {
            $columnsToDrop = [];

            foreach (['venue_name', 'venue_address', 'maps_query'] as $column) {
                if (Schema::hasColumn('competitions', $column)) {
                    $columnsToDrop[] = $column;
                }
            }

            if ($columnsToDrop !== []) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
