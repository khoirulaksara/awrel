<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('awrel_settings')) {
            return;
        }

        if (! Schema::hasColumn('awrel_settings', 'tenant_id')) {
            Schema::table('awrel_settings', function (Blueprint $table): void {
                $table->string('tenant_id', 64)->nullable()->after('id')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('awrel_settings') && Schema::hasColumn('awrel_settings', 'tenant_id')) {
            Schema::table('awrel_settings', function (Blueprint $table): void {
                $table->dropIndex(['tenant_id']);
                $table->dropColumn('tenant_id');
            });
        }
    }
};
