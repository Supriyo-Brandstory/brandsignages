<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            if (!Schema::hasColumn('contacts', 'monday_item_id')) {
                $table->string('monday_item_id')->nullable()->after('location');
            }
            if (!Schema::hasColumn('contacts', 'monday_sync_status')) {
                $table->string('monday_sync_status')->default('pending')->after('monday_item_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            if (Schema::hasColumn('contacts', 'monday_sync_status')) {
                $table->dropColumn('monday_sync_status');
            }
            if (Schema::hasColumn('contacts', 'monday_item_id')) {
                $table->dropColumn('monday_item_id');
            }
        });
    }
};
