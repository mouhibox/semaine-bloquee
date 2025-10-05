<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('levels', function (Blueprint $table) {
            if (!Schema::hasColumn('levels', 'code')) {
                $table->string('code')->after('id');
            }
            // Ajoutez les autres colonnes de la même manière
            // if (!Schema::hasColumn('levels', 'autre_colonne')) {
            //     $table->string('autre_colonne');
            // }
        });
    }

    public function down(): void
    {
        Schema::table('levels', function (Blueprint $table) {
            if (Schema::hasColumn('levels', 'code')) {
                $table->dropColumn('code');
            }
            // Supprimez les autres colonnes de la même manière
        });
    }
};
