<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Primary rules were replaced by roles' address checks, in Access.
    public function up(): void
    {
        Schema::table('access_google_rules', function (Blueprint $table) {
            $table->dropColumn('primary');
        });
        DB::table('settings')->where('key', 'access_google.missed')->delete();
    }

    public function down(): void
    {
        Schema::table('access_google_rules', function (Blueprint $table) {
            $table->boolean('primary')->default(false)->after('sub_ous');
        });
    }
};
