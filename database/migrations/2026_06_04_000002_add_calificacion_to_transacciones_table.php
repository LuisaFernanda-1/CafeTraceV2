<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transacciones', function (Blueprint $table) {
            $table->tinyInteger('calificacion')->unsigned()->nullable()->after('notas_caficultor');
            $table->text('comentario_calificacion')->nullable()->after('calificacion');
        });
    }

    public function down(): void
    {
        Schema::table('transacciones', function (Blueprint $table) {
            $table->dropColumn(['calificacion', 'comentario_calificacion']);
        });
    }
};
