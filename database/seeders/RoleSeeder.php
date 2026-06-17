<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insertOrIgnore([
            [
                'nombre'      => 'administrador',
                'descripcion' => 'Administrador del sistema con acceso total',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'nombre'      => 'caficultor',
                'descripcion' => 'Productor de café que registra y vende lotes',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'nombre'      => 'comprador',
                'descripcion' => 'Comprador de café (cafeterías, tostadores, exportadores)',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
