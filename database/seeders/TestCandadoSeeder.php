<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\LoteCafe;
use App\Models\Transaccion;

/**
 * Seeder de prueba: verifica el candado de protección en lotes con compras.
 *
 * Credenciales:
 *   Caficultor → prueba.caficultor@cafetrace.test / test1234
 *   Comprador  → prueba.comprador@cafetrace.test  / test1234
 *
 * Resultado esperado en la UI:
 *   LOTE-PRUEBA-001  → CANDADO  (transacción completada)
 *   LOTE-PRUEBA-002  → CANDADO  (transacción en_proceso)
 *   LOTE-PRUEBA-003  → CANDADO  (transacción pendiente)
 *   LOTE-PRUEBA-004  → ELIMINAR (sin compras, estado disponible)
 *   LOTE-PRUEBA-005  → ELIMINAR (sin compras, estado disponible)
 */
class TestCandadoSeeder extends Seeder
{
    public function run(): void
    {
        $rolCaficultor = Role::where('nombre', 'caficultor')->firstOrFail();
        $rolComprador  = Role::where('nombre', 'comprador')->firstOrFail();

        // ── USUARIOS DE PRUEBA ────────────────────────────────────────────────
        $caficultor = User::firstOrCreate(
            ['email' => 'prueba.caficultor@cafetrace.test'],
            [
                'name'                  => 'Jorge Luis Villamizar Perez',
                'password'              => Hash::make('test1234'),
                'role_id'               => $rolCaficultor->id,
                'estado'                => 'activo',
                'email_verified_at'     => now(),
                'telefono'              => '3112223344',
                'documento'             => '5599001122',
                'nombre_finca'          => 'Finca El Condor',
                'municipio'             => 'Chitagá',
                'departamento'          => 'Norte de Santander',
                'hectareas'             => 6.5,
                'direccion'             => 'Vereda La Laguna km 3',
                'cuenta_bancaria'       => '405012345678',
            ]
        );

        $comprador = User::firstOrCreate(
            ['email' => 'prueba.comprador@cafetrace.test'],
            [
                'name'                  => 'Valentina Rojas Contreras',
                'password'              => Hash::make('test1234'),
                'role_id'               => $rolComprador->id,
                'estado'                => 'activo',
                'email_verified_at'     => now(),
                'telefono'              => '3187776655',
                'documento'             => '1094556677',
                'nombre_empresa'        => 'Tostadora Norte S.A.S.',
                'nit'                   => '900111222-5',
                'tipo_comprador'        => 'tostador',
                'municipio'             => 'Pamplona',
                'departamento'          => 'Norte de Santander',
                'direccion'             => 'Carrera 5 # 10-22, Pamplona',
            ]
        );

        // ── LOTES ─────────────────────────────────────────────────────────────
        $timestamp = now();

        $definiciones = [
            [
                'codigo_lote'               => 'LOTE-PRUEBA-001',
                'variedad'                  => 'Castillo',
                'peso_kg'                   => 200.00,
                'peso_disponible'           => 0.00,
                'estado'                    => 'vendido',
                'precio_por_kg'             => 13500.00,
                'altura_msnm'               => 1820,
                'fecha_cosecha'             => '2025-10-01',
                'fecha_despulpado'          => '2025-10-02',
                'fecha_fermentacion'        => '2025-10-04',
                'fecha_lavado'              => '2025-10-05',
                'fecha_secado'              => '2025-10-16',
                'es_organico'               => true,
                'comercio_justo'            => true,
                'puntaje_calidad'           => 85,
                'descripcion'               => 'Lote VENDIDO COMPLETAMENTE — debe mostrar candado en el panel.',
            ],
            [
                'codigo_lote'               => 'LOTE-PRUEBA-002',
                'variedad'                  => 'Caturra',
                'peso_kg'                   => 150.00,
                'peso_disponible'           => 80.00,
                'estado'                    => 'en_proceso',
                'precio_por_kg'             => 12000.00,
                'altura_msnm'               => 1650,
                'fecha_cosecha'             => '2025-11-15',
                'fecha_despulpado'          => '2025-11-16',
                'fecha_fermentacion'        => '2025-11-18',
                'fecha_lavado'              => '2025-11-19',
                'fecha_secado'              => '2025-11-30',
                'es_organico'               => false,
                'comercio_justo'            => false,
                'puntaje_calidad'           => 80,
                'descripcion'               => 'Lote EN PROCESO — tiene compra activa. Debe mostrar candado.',
            ],
            [
                'codigo_lote'               => 'LOTE-PRUEBA-003',
                'variedad'                  => 'Colombia',
                'peso_kg'                   => 100.00,
                'peso_disponible'           => 70.00,
                'estado'                    => 'disponible',
                'precio_por_kg'             => 11500.00,
                'altura_msnm'               => 1700,
                'fecha_cosecha'             => '2026-01-10',
                'fecha_despulpado'          => '2026-01-11',
                'fecha_fermentacion'        => '2026-01-13',
                'fecha_lavado'              => '2026-01-14',
                'fecha_secado'              => '2026-01-24',
                'es_organico'               => false,
                'comercio_justo'            => true,
                'puntaje_calidad'           => 78,
                'descripcion'               => 'Lote DISPONIBLE con compra PENDIENTE de pago — debe mostrar candado.',
            ],
            [
                'codigo_lote'               => 'LOTE-PRUEBA-004',
                'variedad'                  => 'Típica',
                'peso_kg'                   => 90.00,
                'peso_disponible'           => 90.00,
                'estado'                    => 'disponible',
                'precio_por_kg'             => 14000.00,
                'altura_msnm'               => 1900,
                'fecha_cosecha'             => '2026-02-01',
                'fecha_despulpado'          => null,
                'fecha_fermentacion'        => null,
                'fecha_lavado'              => null,
                'fecha_secado'              => null,
                'es_organico'               => true,
                'comercio_justo'            => false,
                'puntaje_calidad'           => 88,
                'descripcion'               => 'Lote SIN COMPRAS — debe mostrar botón eliminar normal (rojo).',
            ],
            [
                'codigo_lote'               => 'LOTE-PRUEBA-005',
                'variedad'                  => 'Bourbon',
                'peso_kg'                   => 120.00,
                'peso_disponible'           => 120.00,
                'estado'                    => 'disponible',
                'precio_por_kg'             => 15500.00,
                'altura_msnm'               => 1750,
                'fecha_cosecha'             => '2026-03-01',
                'fecha_despulpado'          => null,
                'fecha_fermentacion'        => null,
                'fecha_lavado'              => null,
                'fecha_secado'              => null,
                'es_organico'               => true,
                'comercio_justo'            => true,
                'puntaje_calidad'           => 91,
                'descripcion'               => 'Lote SIN COMPRAS — debe mostrar botón eliminar normal (rojo).',
            ],
        ];

        $lotes = [];
        foreach ($definiciones as $def) {
            $payload = json_encode([
                'codigo_lote'   => $def['codigo_lote'],
                'caficultor_id' => $caficultor->id,
                'variedad'      => $def['variedad'],
                'peso_kg'       => $def['peso_kg'],
                'timestamp'     => $timestamp->toISOString(),
            ]);

            $lote = LoteCafe::firstOrCreate(
                ['codigo_lote' => $def['codigo_lote']],
                array_merge($def, [
                    'caficultor_id'              => $caficultor->id,
                    'hash_blockchain'            => hash('sha256', $payload),
                    'fecha_registro_blockchain'  => $timestamp,
                ])
            );
            $lotes[] = $lote;
        }

        // ── TRANSACCIONES (solo para los 3 primeros lotes) ────────────────────
        $transaccionesDef = [
            // LOTE-PRUEBA-001: completada, calificada → candado máximo
            [
                'lote'                    => $lotes[0],
                'cantidad_kg'             => 200.00,
                'estado'                  => 'completada',
                'metodo_pago'             => 'nequi',
                'referencia_pago'         => 'NEQ-20251020-001',
                'notas_comprador'         => 'Para tostado oscuro en nuestra planta.',
                'calificacion'            => 5,
                'comentario_calificacion' => 'Excelente variedad Castillo, muy buen cuerpo y acidez equilibrada.',
                'fecha_confirmacion'      => now()->subDays(50),
                'fecha_entrega'           => now()->subDays(44),
                'fecha_completada'        => now()->subDays(40),
            ],
            // LOTE-PRUEBA-002: en_proceso, sin calificación → candado
            [
                'lote'                    => $lotes[1],
                'cantidad_kg'             => 70.00,
                'estado'                  => 'en_proceso',
                'metodo_pago'             => 'bancolombia',
                'referencia_pago'         => 'BCO-20260110-447',
                'notas_comprador'         => 'Necesito el café antes del 20 de enero.',
                'calificacion'            => null,
                'comentario_calificacion' => null,
                'fecha_confirmacion'      => now()->subDays(8),
                'fecha_entrega'           => null,
                'fecha_completada'        => null,
            ],
            // LOTE-PRUEBA-003: pendiente de pago → también tiene compra = candado
            [
                'lote'                    => $lotes[2],
                'cantidad_kg'             => 30.00,
                'estado'                  => 'pendiente',
                'metodo_pago'             => 'pse',
                'referencia_pago'         => null,
                'notas_comprador'         => 'Aguardo confirmación del pago.',
                'calificacion'            => null,
                'comentario_calificacion' => null,
                'fecha_confirmacion'      => null,
                'fecha_entrega'           => null,
                'fecha_completada'        => null,
            ],
        ];

        foreach ($transaccionesDef as $def) {
            $lote        = $def['lote'];
            $precioTotal = round($lote->precio_por_kg * $def['cantidad_kg'], 2);
            $comision    = Transaccion::calcularComision($precioTotal);

            Transaccion::firstOrCreate(
                [
                    'comprador_id' => $comprador->id,
                    'lote_id'      => $lote->id,
                    'cantidad_kg'  => $def['cantidad_kg'],
                ],
                [
                    'codigo_transaccion'      => Transaccion::generarCodigo(),
                    'caficultor_id'           => $caficultor->id,
                    'precio_por_kg'           => $lote->precio_por_kg,
                    'precio_total'            => $precioTotal,
                    'comision_plataforma'     => $comision,
                    'total_caficultor'        => round($precioTotal - $comision, 2),
                    'estado'                  => $def['estado'],
                    'metodo_pago'             => $def['metodo_pago'],
                    'referencia_pago'         => $def['referencia_pago'],
                    'notas_comprador'         => $def['notas_comprador'],
                    'calificacion'            => $def['calificacion'],
                    'comentario_calificacion' => $def['comentario_calificacion'],
                    'fecha_confirmacion'      => $def['fecha_confirmacion'],
                    'fecha_entrega'           => $def['fecha_entrega'],
                    'fecha_completada'        => $def['fecha_completada'],
                ]
            );
        }

        $this->command->info('');
        $this->command->info('  ✓ TestCandadoSeeder ejecutado correctamente');
        $this->command->info('');
        $this->command->info('  CREDENCIALES DE PRUEBA:');
        $this->command->info('  Caficultor → prueba.caficultor@cafetrace.test  /  test1234');
        $this->command->info('  Comprador  → prueba.comprador@cafetrace.test   /  test1234');
        $this->command->info('');
        $this->command->info('  LOTES Y RESULTADO ESPERADO:');
        $this->command->info('  LOTE-PRUEBA-001  →  🔒 Candado  (vendido, completada + calificada)');
        $this->command->info('  LOTE-PRUEBA-002  →  🔒 Candado  (en_proceso)');
        $this->command->info('  LOTE-PRUEBA-003  →  🔒 Candado  (pendiente de pago)');
        $this->command->info('  LOTE-PRUEBA-004  →  🗑  Eliminar  (sin compras)');
        $this->command->info('  LOTE-PRUEBA-005  →  🗑  Eliminar  (sin compras)');
        $this->command->info('');
    }
}
