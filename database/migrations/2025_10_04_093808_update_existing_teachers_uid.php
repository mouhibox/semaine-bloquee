<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Check if uid column exists and if it has unique constraint
        $hasUniqueConstraint = false;

        try {
            // Try to add unique constraint (will fail if it already exists)
            Schema::table('teachers', function (Blueprint $table) {
                $table->unique('uid');
            });
        } catch (\Exception $e) {
            $hasUniqueConstraint = true;
        }

        // Update existing teachers with auto-generated UIDs if they're empty
        DB::table('teachers')
            ->whereNull('uid')
            ->orWhere('uid', '')
            ->get()
            ->each(function ($teacher) {
                DB::table('teachers')
                    ->where('id', $teacher->id)
                    ->update(['uid' => 'T' . str_pad($teacher->id, 5, '0', STR_PAD_LEFT)]);
            });

        // Add grade column if it doesn't exist
        if (!Schema::hasColumn('teachers', 'grade')) {
            Schema::table('teachers', function (Blueprint $table) {
                $table->string('grade')->nullable()->after('specialty');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('teachers', 'grade')) {
            Schema::table('teachers', function (Blueprint $table) {
                $table->dropColumn('grade');
            });
        }
    }
};
