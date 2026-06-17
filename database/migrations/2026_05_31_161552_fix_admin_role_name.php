<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('roles')
            ->where('nombre', 'Admin')
            ->update(['nombre' => 'administrador']);
    }

    public function down(): void
    {
        DB::table('roles')
            ->where('nombre', 'administrador')
            ->update(['nombre' => 'Admin']);
    }
};
