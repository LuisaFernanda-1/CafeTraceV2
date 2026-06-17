<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\LoteCafe;
use App\Models\Transaccion;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $rolCaficultor = Role::where('nombre', 'caficultor')->firstOrFail();
        $rolComprador  = Role::where('nombre', 'comprador')->firstOrFail();

        // ─── CAFICULTORES ────────────────────────────────────────────────────────
        $caficultores = [
            [
                'name'          => 'Carlos Andrés Muñoz Ospina',
                'email'         => 'carlos.munoz@cafetrace.demo',
                'telefono'      => '3124567890',
                'documento'     => '1023456789',
                'direccion'     => 'Vereda La Esperanza, km 4 vía Pitalito',
                'nombre_finca'  => 'Finca El Paraíso',
                'hectareas'     => 8.5,
                'ubicacion_gps' => '1.8547° N, 76.0524° W',
                'departamento'  => 'Huila',
                'municipio'     => 'Pitalito',
            ],
            [
                'name'          => 'Luz Marina Cardona Vélez',
                'email'         => 'luz.cardona@cafetrace.demo',
                'telefono'      => '3187654321',
                'documento'     => '43876543',
                'direccion'     => 'Vereda El Jardín, corregimiento Jardín',
                'nombre_finca'  => 'Finca Las Margaritas',
                'hectareas'     => 5.2,
                'ubicacion_gps' => '5.5988° N, 75.8181° W',
                'departamento'  => 'Antioquia',
                'municipio'     => 'Jardín',
            ],
            [
                'name'          => 'Héctor Fabio Gómez Ríos',
                'email'         => 'hector.gomez@cafetrace.demo',
                'telefono'      => '3209876543',
                'documento'     => '79234567',
                'direccion'     => 'Vereda Naranjos, finca propia',
                'nombre_finca'  => 'Hacienda Los Naranjos',
                'hectareas'     => 14.0,
                'ubicacion_gps' => '4.5339° N, 75.6811° W',
                'departamento'  => 'Quindío',
                'municipio'     => 'Salento',
            ],
            [
                'name'          => 'Diana Marcela Toro Castaño',
                'email'         => 'diana.toro@cafetrace.demo',
                'telefono'      => '3156789012',
                'documento'     => '52678901',
                'direccion'     => 'Vereda El Mirador, sector cafetero',
                'nombre_finca'  => 'Finca Bella Vista',
                'hectareas'     => 3.8,
                'ubicacion_gps' => '2.4448° N, 76.6147° W',
                'departamento'  => 'Nariño',
                'municipio'     => 'La Unión',
            ],
            [
                'name'          => 'Rodrigo Emilio Patiño Zuluaga',
                'email'         => 'rodrigo.patino@cafetrace.demo',
                'telefono'      => '3012345678',
                'documento'     => '71456789',
                'direccion'     => 'Vereda La Palma, municipio de Chinchiná',
                'nombre_finca'  => 'Finca La Candelaria',
                'hectareas'     => 11.3,
                'ubicacion_gps' => '5.0000° N, 75.6042° W',
                'departamento'  => 'Caldas',
                'municipio'     => 'Chinchiná',
            ],
        ];

        $usuariosCaficultores = [];
        foreach ($caficultores as $data) {
            $usuariosCaficultores[] = User::firstOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password'           => Hash::make('demo1234'),
                    'role_id'            => $rolCaficultor->id,
                    'estado'             => 'activo',
                    'email_verified_at'  => now(),
                    'cuenta_bancaria'    => '4050' . rand(100000000, 999999999),
                ])
            );
        }

        // ─── COMPRADORES ─────────────────────────────────────────────────────────
        $compradores = [
            [
                'name'           => 'Sofía Alejandra Herrera Montoya',
                'email'          => 'sofia.herrera@cafetrace.demo',
                'telefono'       => '3145551234',
                'documento'      => '32987654',
                'direccion'      => 'Calle 10 # 43-55, El Poblado, Medellín',
                'nombre_empresa' => 'Tostadores del Eje Cafetero S.A.S.',
                'nit'            => '901234567-1',
                'tipo_comprador' => 'tostador',
            ],
            [
                'name'           => 'Andrés Felipe Salazar Arango',
                'email'          => 'andres.salazar@cafetrace.demo',
                'telefono'       => '3198765432',
                'documento'      => '1067890123',
                'direccion'      => 'Carrera 7 # 32-18, La Candelaria, Bogotá',
                'nombre_empresa' => 'Café Origen Bogotá',
                'nit'            => '900876543-2',
                'tipo_comprador' => 'cafeteria',
            ],
            [
                'name'           => 'María Cristina Botero Londoño',
                'email'          => 'maria.botero@cafetrace.demo',
                'telefono'       => '3106543210',
                'documento'      => '43654321',
                'direccion'      => 'Zona Franca del Pacífico, Cali',
                'nombre_empresa' => 'Colombian Fine Coffee Export LLC',
                'nit'            => '890345678-3',
                'tipo_comprador' => 'exportador',
            ],
            [
                'name'           => 'Juan Pablo Restrepo Álvarez',
                'email'          => 'juanpablo.restrepo@cafetrace.demo',
                'telefono'       => '3174321098',
                'documento'      => '1088123456',
                'direccion'      => 'Carrera 2 # 20-10, Armenia',
                'nombre_empresa' => 'Cafetería Quindío Gourmet',
                'nit'            => '900654321-4',
                'tipo_comprador' => 'cafeteria',
            ],
        ];

        $usuariosCompradores = [];
        foreach ($compradores as $data) {
            $usuariosCompradores[] = User::firstOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password'          => Hash::make('demo1234'),
                    'role_id'           => $rolComprador->id,
                    'estado'            => 'activo',
                    'email_verified_at' => now(),
                ])
            );
        }

        // ─── LOTES DE CAFÉ ───────────────────────────────────────────────────────
        $lotesDef = [
            // Carlos Muñoz – Huila
            [
                'caficultor_idx'      => 0,
                'variedad'            => 'Caturra',
                'peso_kg'             => 250.00,
                'peso_disponible'     => 250.00,
                'altura_msnm'         => 1750,
                'fecha_cosecha'       => '2025-11-12',
                'fecha_despulpado'    => '2025-11-13',
                'fecha_fermentacion'  => '2025-11-15',
                'fecha_lavado'        => '2025-11-16',
                'fecha_secado'        => '2025-11-28',
                'es_organico'         => true,
                'comercio_justo'      => true,
                'puntaje_calidad'     => 88,
                'precio_por_kg'       => 14500.00,
                'estado'              => 'disponible',
                'descripcion'         => 'Café de alta montaña del Huila, proceso lavado natural, notas a frutos rojos y chocolate oscuro.',
            ],
            [
                'caficultor_idx'      => 0,
                'variedad'            => 'Colombia',
                'peso_kg'             => 180.00,
                'peso_disponible'     => 60.00,
                'altura_msnm'         => 1720,
                'fecha_cosecha'       => '2025-10-05',
                'fecha_despulpado'    => '2025-10-06',
                'fecha_fermentacion'  => '2025-10-08',
                'fecha_lavado'        => '2025-10-09',
                'fecha_secado'        => '2025-10-20',
                'es_organico'         => false,
                'comercio_justo'      => true,
                'puntaje_calidad'     => 82,
                'precio_por_kg'       => 12800.00,
                'estado'              => 'en_proceso',
                'descripcion'         => 'Variedad Colombia resistente a la roya, perfil balanceado con acidez media y cuerpo suave.',
            ],

            // Luz Marina Cardona – Antioquia
            [
                'caficultor_idx'      => 1,
                'variedad'            => 'Castillo',
                'peso_kg'             => 320.00,
                'peso_disponible'     => 320.00,
                'altura_msnm'         => 1680,
                'fecha_cosecha'       => '2025-12-01',
                'fecha_despulpado'    => '2025-12-02',
                'fecha_fermentacion'  => '2025-12-04',
                'fecha_lavado'        => '2025-12-05',
                'fecha_secado'        => '2025-12-18',
                'es_organico'         => true,
                'comercio_justo'      => false,
                'puntaje_calidad'     => 85,
                'precio_por_kg'       => 13200.00,
                'estado'              => 'disponible',
                'descripcion'         => 'Castillo del suroeste antioqueño, proceso honey, dulzura pronunciada con notas a caramelo y mandarina.',
            ],
            [
                'caficultor_idx'      => 1,
                'variedad'            => 'Geisha',
                'peso_kg'             => 80.00,
                'peso_disponible'     => 80.00,
                'altura_msnm'         => 1900,
                'fecha_cosecha'       => '2026-01-10',
                'fecha_despulpado'    => '2026-01-11',
                'fecha_fermentacion'  => '2026-01-14',
                'fecha_lavado'        => '2026-01-15',
                'fecha_secado'        => '2026-01-28',
                'es_organico'         => true,
                'comercio_justo'      => true,
                'puntaje_calidad'     => 92,
                'precio_por_kg'       => 38000.00,
                'estado'              => 'disponible',
                'descripcion'         => 'Geisha de alta gama cultivada a casi 1900 msnm, perfil floral excepcional con notas a jazmín, bergamota y té negro.',
            ],

            // Héctor Gómez – Quindío
            [
                'caficultor_idx'      => 2,
                'variedad'            => 'Bourbon',
                'peso_kg'             => 450.00,
                'peso_disponible'     => 450.00,
                'altura_msnm'         => 1580,
                'fecha_cosecha'       => '2025-11-20',
                'fecha_despulpado'    => '2025-11-21',
                'fecha_fermentacion'  => '2025-11-23',
                'fecha_lavado'        => '2025-11-24',
                'fecha_secado'        => '2025-12-05',
                'es_organico'         => false,
                'comercio_justo'      => false,
                'puntaje_calidad'     => 80,
                'precio_por_kg'       => 11500.00,
                'estado'              => 'disponible',
                'descripcion'         => 'Bourbon del Quindío con proceso natural, cuerpo intenso y notas a ciruela y cacao.',
            ],
            [
                'caficultor_idx'      => 2,
                'variedad'            => 'Castillo',
                'peso_kg'             => 200.00,
                'peso_disponible'     => 0.00,
                'altura_msnm'         => 1550,
                'fecha_cosecha'       => '2025-09-15',
                'fecha_despulpado'    => '2025-09-16',
                'fecha_fermentacion'  => '2025-09-18',
                'fecha_lavado'        => '2025-09-19',
                'fecha_secado'        => '2025-09-30',
                'es_organico'         => false,
                'comercio_justo'      => true,
                'puntaje_calidad'     => 79,
                'precio_por_kg'       => 11000.00,
                'estado'              => 'vendido',
                'descripcion'         => 'Lote ya comercializado en su totalidad. Castillo estándar, proceso lavado.',
            ],

            // Diana Toro – Nariño
            [
                'caficultor_idx'      => 3,
                'variedad'            => 'Típica',
                'peso_kg'             => 150.00,
                'peso_disponible'     => 150.00,
                'altura_msnm'         => 2050,
                'fecha_cosecha'       => '2026-01-25',
                'fecha_despulpado'    => '2026-01-26',
                'fecha_fermentacion'  => '2026-01-29',
                'fecha_lavado'        => '2026-01-30',
                'fecha_secado'        => '2026-02-12',
                'es_organico'         => true,
                'comercio_justo'      => true,
                'puntaje_calidad'     => 90,
                'precio_por_kg'       => 18500.00,
                'estado'              => 'disponible',
                'descripcion'         => 'Típica de Nariño cultivada a más de 2000 msnm, proceso lavado, acidez brillante con notas a frutos cítricos y panela.',
            ],
            [
                'caficultor_idx'      => 3,
                'variedad'            => 'Bourbon',
                'peso_kg'             => 120.00,
                'peso_disponible'     => 45.00,
                'altura_msnm'         => 1980,
                'fecha_cosecha'       => '2025-12-10',
                'fecha_despulpado'    => '2025-12-11',
                'fecha_fermentacion'  => '2025-12-13',
                'fecha_lavado'        => '2025-12-14',
                'fecha_secado'        => '2025-12-26',
                'es_organico'         => true,
                'comercio_justo'      => false,
                'puntaje_calidad'     => 87,
                'precio_por_kg'       => 16000.00,
                'estado'              => 'en_proceso',
                'descripcion'         => 'Bourbon anaeróbico de Nariño, perfil complejo con notas a vino tinto, cereza y especias.',
            ],

            // Rodrigo Patiño – Caldas
            [
                'caficultor_idx'      => 4,
                'variedad'            => 'Caturra',
                'peso_kg'             => 500.00,
                'peso_disponible'     => 500.00,
                'altura_msnm'         => 1650,
                'fecha_cosecha'       => '2025-11-05',
                'fecha_despulpado'    => '2025-11-06',
                'fecha_fermentacion'  => '2025-11-08',
                'fecha_lavado'        => '2025-11-09',
                'fecha_secado'        => '2025-11-22',
                'es_organico'         => false,
                'comercio_justo'      => false,
                'puntaje_calidad'     => 78,
                'precio_por_kg'       => 10800.00,
                'estado'              => 'disponible',
                'descripcion'         => 'Caturra de Caldas, proceso lavado tradicional, sabor equilibrado apto para tostado medio-oscuro.',
            ],
            [
                'caficultor_idx'      => 4,
                'variedad'            => 'Colombia',
                'peso_kg'             => 300.00,
                'peso_disponible'     => 300.00,
                'altura_msnm'         => 1700,
                'fecha_cosecha'       => '2026-02-01',
                'fecha_despulpado'    => '2026-02-02',
                'fecha_fermentacion'  => '2026-02-04',
                'fecha_lavado'        => '2026-02-05',
                'fecha_secado'        => '2026-02-18',
                'es_organico'         => false,
                'comercio_justo'      => true,
                'puntaje_calidad'     => 81,
                'precio_por_kg'       => 12000.00,
                'estado'              => 'disponible',
                'descripcion'         => 'Colombia variedad resistente, lote de nueva cosecha 2026, proceso semi-lavado con notas a nuez y caramelo.',
            ],
        ];

        $lotes = [];
        foreach ($lotesDef as $i => $def) {
            $caficultor = $usuariosCaficultores[$def['caficultor_idx']];
            $codigoBase = strtoupper(substr($def['variedad'], 0, 3))
                        . '-' . substr($def['departamento'] ?? $caficultor->departamento, 0, 3)
                        . '-' . date('Ymd', strtotime($def['fecha_cosecha']))
                        . '-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT);

            unset($def['caficultor_idx']);

            $lote = LoteCafe::firstOrCreate(
                ['codigo_lote' => $codigoBase],
                array_merge($def, [
                    'caficultor_id'              => $caficultor->id,
                    'codigo_lote'                => $codigoBase,
                    'hash_blockchain'            => '0x' . hash('sha256', $codigoBase . $caficultor->email),
                    'fecha_registro_blockchain'  => now()->subDays(rand(1, 60)),
                ])
            );
            $lotes[] = $lote;
        }

        // ─── TRANSACCIONES ───────────────────────────────────────────────────────
        $transaccionesDef = [
            // Completada: comprador 0 (tostador) compra lote 1 (Castillo Antioquia)
            [
                'comprador_idx'         => 0,
                'lote_idx'              => 2,
                'cantidad_kg'           => 100.00,
                'estado'                => 'completada',
                'metodo_pago'           => 'transferencia',
                'referencia_pago'       => 'TRF-2025-0041782',
                'notas_comprador'       => 'Necesito el café para mezcla espresso de temporada navideña.',
                'notas_caficultor'      => 'Lote embalado en sacos de 50 kg con ficha técnica incluida.',
                'calificacion'          => 5,
                'comentario_calificacion' => 'Excelente calidad, aroma impresionante y entrega a tiempo. Definitivamente repetiremos.',
                'fecha_confirmacion'    => now()->subDays(45),
                'fecha_entrega'         => now()->subDays(40),
                'fecha_completada'      => now()->subDays(35),
            ],
            // Completada: comprador 1 (cafeteria) compra lote 0 (Caturra Huila)
            [
                'comprador_idx'         => 1,
                'lote_idx'              => 0,
                'cantidad_kg'           => 80.00,
                'estado'                => 'completada',
                'metodo_pago'           => 'pse',
                'referencia_pago'       => 'PSE-20251105-99834',
                'notas_comprador'       => 'Para nuestro menú de cafés especiales de fin de año.',
                'notas_caficultor'      => 'Incluyo certificado de origen y ficha de catación.',
                'calificacion'          => 4,
                'comentario_calificacion' => 'Muy buen café, el proceso lavado se nota en la taza. Leve retraso en envío pero bien resuelto.',
                'fecha_confirmacion'    => now()->subDays(55),
                'fecha_entrega'         => now()->subDays(50),
                'fecha_completada'      => now()->subDays(48),
            ],
            // Completada: comprador 2 (exportador) compra lote 5 (Castillo vendido Quindío)
            [
                'comprador_idx'         => 2,
                'lote_idx'              => 5,
                'cantidad_kg'           => 200.00,
                'estado'                => 'completada',
                'metodo_pago'           => 'transferencia',
                'referencia_pago'       => 'EXP-INT-20251001-0072',
                'notas_comprador'       => 'Envío a Estados Unidos, se requiere certificado fitosanitario.',
                'notas_caficultor'      => 'Documentación de exportación lista. Café en sacos de 70 kg.',
                'calificacion'          => 4,
                'comentario_calificacion' => 'Buen proceso de venta en plataforma. El café cumplió con los estándares para exportación.',
                'fecha_confirmacion'    => now()->subDays(90),
                'fecha_entrega'         => now()->subDays(82),
                'fecha_completada'      => now()->subDays(78),
            ],
            // En proceso: comprador 3 (cafeteria) compra lote 7 (Bourbon Nariño en proceso)
            [
                'comprador_idx'         => 3,
                'lote_idx'              => 7,
                'cantidad_kg'           => 75.00,
                'estado'                => 'en_proceso',
                'metodo_pago'           => 'efectivo',
                'referencia_pago'       => null,
                'notas_comprador'       => 'Interesados en el proceso anaeróbico para nuestro menú de catación.',
                'notas_caficultor'      => 'Preparando el lote para entrega. Coordinar con transportadora.',
                'calificacion'          => null,
                'comentario_calificacion' => null,
                'fecha_confirmacion'    => now()->subDays(10),
                'fecha_entrega'         => null,
                'fecha_completada'      => null,
            ],
            // Confirmada: comprador 0 (tostador) compra lote 3 (Geisha Antioquia)
            [
                'comprador_idx'         => 0,
                'lote_idx'              => 3,
                'cantidad_kg'           => 30.00,
                'estado'                => 'confirmada',
                'metodo_pago'           => 'transferencia',
                'referencia_pago'       => 'TRF-2026-0001234',
                'notas_comprador'       => 'Para nuestra línea premium Single Origin. Máx puntaje por favor.',
                'notas_caficultor'      => null,
                'calificacion'          => null,
                'comentario_calificacion' => null,
                'fecha_confirmacion'    => now()->subDays(3),
                'fecha_entrega'         => null,
                'fecha_completada'      => null,
            ],
            // Pendiente: comprador 1 (cafeteria) compra lote 6 (Típica Nariño)
            [
                'comprador_idx'         => 1,
                'lote_idx'              => 6,
                'cantidad_kg'           => 50.00,
                'estado'                => 'pendiente',
                'metodo_pago'           => 'pse',
                'referencia_pago'       => null,
                'notas_comprador'       => 'Queremos probar el café de Nariño para nuestra carta de origen.',
                'notas_caficultor'      => null,
                'calificacion'          => null,
                'comentario_calificacion' => null,
                'fecha_confirmacion'    => null,
                'fecha_entrega'         => null,
                'fecha_completada'      => null,
            ],
            // Cancelada: comprador 2 (exportador) compra lote 4 (Bourbon Quindío)
            [
                'comprador_idx'         => 2,
                'lote_idx'              => 4,
                'cantidad_kg'           => 120.00,
                'estado'                => 'cancelada',
                'metodo_pago'           => 'transferencia',
                'referencia_pago'       => null,
                'notas_comprador'       => 'Cancelado por cambio en requerimientos del cliente en destino.',
                'notas_caficultor'      => 'Entendido, el lote sigue disponible.',
                'calificacion'          => null,
                'comentario_calificacion' => null,
                'fecha_confirmacion'    => null,
                'fecha_entrega'         => null,
                'fecha_completada'      => null,
            ],
            // Completada: comprador 3 (cafeteria) compra lote 8 (Caturra Caldas)
            [
                'comprador_idx'         => 3,
                'lote_idx'              => 8,
                'cantidad_kg'           => 150.00,
                'estado'                => 'completada',
                'metodo_pago'           => 'efectivo',
                'referencia_pago'       => 'EFC-ARM-20251210-001',
                'notas_comprador'       => 'Para consumo interno de la cadena de cafeterías en Armenia.',
                'notas_caficultor'      => 'Entregado en bodega central Armenia. Recibo firmado.',
                'calificacion'          => 3,
                'comentario_calificacion' => 'Café estándar, cumple para espresso diario. La plataforma facilitó el contacto directo con el productor.',
                'fecha_confirmacion'    => now()->subDays(30),
                'fecha_entrega'         => now()->subDays(25),
                'fecha_completada'      => now()->subDays(22),
            ],
        ];

        foreach ($transaccionesDef as $def) {
            $comprador  = $usuariosCompradores[$def['comprador_idx']];
            $lote       = $lotes[$def['lote_idx']];
            $caficultor = $usuariosCaficultores[array_search(
                $lote->caficultor_id,
                array_map(fn($u) => $u->id, $usuariosCaficultores)
            )];

            $precioKg    = $lote->precio_por_kg;
            $cantidadKg  = $def['cantidad_kg'];
            $precioTotal = round($precioKg * $cantidadKg, 2);
            $comision    = Transaccion::calcularComision($precioTotal);
            $totalCafic  = round($precioTotal - $comision, 2);

            Transaccion::firstOrCreate(
                [
                    'comprador_id'  => $comprador->id,
                    'lote_id'       => $lote->id,
                    'cantidad_kg'   => $cantidadKg,
                ],
                [
                    'codigo_transaccion'      => Transaccion::generarCodigo(),
                    'caficultor_id'           => $lote->caficultor_id,
                    'precio_por_kg'           => $precioKg,
                    'precio_total'            => $precioTotal,
                    'comision_plataforma'     => $comision,
                    'total_caficultor'        => $totalCafic,
                    'estado'                  => $def['estado'],
                    'metodo_pago'             => $def['metodo_pago'],
                    'referencia_pago'         => $def['referencia_pago'],
                    'notas_comprador'         => $def['notas_comprador'],
                    'notas_caficultor'        => $def['notas_caficultor'],
                    'calificacion'            => $def['calificacion'],
                    'comentario_calificacion' => $def['comentario_calificacion'],
                    'fecha_confirmacion'      => $def['fecha_confirmacion'],
                    'fecha_entrega'           => $def['fecha_entrega'],
                    'fecha_completada'        => $def['fecha_completada'],
                ]
            );
        }
    }
}
