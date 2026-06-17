<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\LoteCafe;
use App\Models\Transaccion;

class DemoDataExpandedSeeder extends Seeder
{
    public function run(): void
    {
        $rolCaficultor = Role::where('nombre', 'caficultor')->firstOrFail();
        $rolComprador  = Role::where('nombre', 'comprador')->firstOrFail();

        // ─── NUEVOS CAFICULTORES ─────────────────────────────────────────────────
        // Mix de estados: activo, pendiente, inactivo
        $nuevosCaficultores = [

            // ── ACTIVOS (con finca y datos completos, tendrán lotes) ──────────────
            [
                'name'          => 'Ana Lucía Mejía Giraldo',
                'email'         => 'ana.mejia@cafetrace.demo',
                'telefono'      => '3113456789',
                'documento'     => '31876543',
                'direccion'     => 'Vereda La Cumbre, corregimiento La Chapa, Sevilla',
                'nombre_finca'  => 'Finca El Mirador del Valle',
                'hectareas'     => 6.4,
                'ubicacion_gps' => '4.2681° N, 75.9383° W',
                'departamento'  => 'Valle del Cauca',
                'municipio'     => 'Sevilla',
                'estado'        => 'activo',
                'cuenta_bancaria' => '405027834561',
            ],
            [
                'name'          => 'Rosa Elena Vargas Perdomo',
                'email'         => 'rosa.vargas@cafetrace.demo',
                'telefono'      => '3166789012',
                'documento'     => '36789012',
                'direccion'     => 'Vereda Alto del Obispo, km 7 vía Acevedo–San Agustín',
                'nombre_finca'  => 'Finca La Estrella',
                'hectareas'     => 9.1,
                'ubicacion_gps' => '1.8213° N, 75.8887° W',
                'departamento'  => 'Huila',
                'municipio'     => 'Acevedo',
                'estado'        => 'activo',
                'cuenta_bancaria' => '405098123456',
            ],

            // ── PENDIENTES (registrados, esperando aprobación del admin) ──────────
            [
                'name'          => 'Jorge Luis Salcedo Ibarra',
                'email'         => 'jorge.salcedo@cafetrace.demo',
                'telefono'      => '3204567890',
                'documento'     => '76543210',
                'direccion'     => 'Vereda La Floresta, corregimiento El Plateado, El Tambo',
                'nombre_finca'  => 'Finca El Pomar',
                'hectareas'     => 4.5,
                'ubicacion_gps' => '2.4967° N, 76.8119° W',
                'departamento'  => 'Cauca',
                'municipio'     => 'El Tambo',
                'estado'        => 'pendiente',
                'cuenta_bancaria' => null,
            ],
            [
                'name'          => 'María Amparo Quintero Londoño',
                'email'         => 'maria.quintero@cafetrace.demo',
                'telefono'      => '3185678901',
                'documento'     => '46801234',
                'direccion'     => 'Vereda El Vergel, sector vía Manizales, Fresno',
                'nombre_finca'  => 'Finca La Esperanza Tolimense',
                'hectareas'     => 7.2,
                'ubicacion_gps' => '5.1495° N, 75.0365° W',
                'departamento'  => 'Tolima',
                'municipio'     => 'Fresno',
                'estado'        => 'pendiente',
                'cuenta_bancaria' => null,
            ],
            [
                'name'          => 'William Fernando Castro Nieto',
                'email'         => 'william.castro@cafetrace.demo',
                'telefono'      => '3219876543',
                'documento'     => '91234567',
                'direccion'     => 'Vereda Peña Blanca, finca propia, Barbosa',
                'nombre_finca'  => 'Finca Los Almendros',
                'hectareas'     => 3.3,
                'ubicacion_gps' => '5.9340° N, 73.6120° W',
                'departamento'  => 'Santander',
                'municipio'     => 'Barbosa',
                'estado'        => 'pendiente',
                'cuenta_bancaria' => null,
            ],
            [
                'name'          => 'Cesar Augusto Pedraza Morales',
                'email'         => 'cesar.pedraza@cafetrace.demo',
                'telefono'      => '3142345678',
                'documento'     => '1023789456',
                'direccion'     => 'Vereda La Sierra, veredas altas, Fusagasugá',
                'nombre_finca'  => 'Finca Altamira',
                'hectareas'     => 2.8,
                'ubicacion_gps' => '4.3370° N, 74.3640° W',
                'departamento'  => 'Cundinamarca',
                'municipio'     => 'Fusagasugá',
                'estado'        => 'pendiente',
                'cuenta_bancaria' => null,
            ],
            [
                'name'          => 'Fabio Antonio Bermúdez Portilla',
                'email'         => 'fabio.bermudez@cafetrace.demo',
                'telefono'      => '3177654321',
                'documento'     => '98765432',
                'direccion'     => 'Vereda La Caldera, municipio de Sandoná',
                'nombre_finca'  => 'Finca San Francisco',
                'hectareas'     => 5.9,
                'ubicacion_gps' => '1.2820° N, 77.4700° W',
                'departamento'  => 'Nariño',
                'municipio'     => 'Sandoná',
                'estado'        => 'pendiente',
                'cuenta_bancaria' => null,
            ],
            [
                'name'          => 'Jaime Hernando López Echeverri',
                'email'         => 'jaime.lopez@cafetrace.demo',
                'telefono'      => '3108901234',
                'documento'     => '71901234',
                'direccion'     => 'Vereda La Honda, sector El Vergel, Andes',
                'nombre_finca'  => 'Finca La Unión',
                'hectareas'     => 8.0,
                'ubicacion_gps' => '5.6560° N, 75.8800° W',
                'departamento'  => 'Antioquia',
                'municipio'     => 'Andes',
                'estado'        => 'pendiente',
                'cuenta_bancaria' => null,
            ],
            [
                'name'          => 'Isabel Cristina Monsalve Arango',
                'email'         => 'isabel.monsalve@cafetrace.demo',
                'telefono'      => '3153210987',
                'documento'     => '32012345',
                'direccion'     => 'Vereda El Bosque, vía al Páramo, Filandia',
                'nombre_finca'  => 'Finca Montebello',
                'hectareas'     => 4.1,
                'ubicacion_gps' => '4.6742° N, 75.6542° W',
                'departamento'  => 'Quindío',
                'municipio'     => 'Filandia',
                'estado'        => 'pendiente',
                'cuenta_bancaria' => null,
            ],

            // ── INACTIVO (cuenta suspendida o rechazada) ─────────────────────────
            [
                'name'          => 'Olga Patricia Ríos Bedoya',
                'email'         => 'olga.rios@cafetrace.demo',
                'telefono'      => '3191234567',
                'documento'     => '43112233',
                'direccion'     => 'Vereda Manzanares, sector La Palma, Villamaría',
                'nombre_finca'  => 'Finca El Retiro',
                'hectareas'     => 6.0,
                'ubicacion_gps' => '5.0651° N, 75.4956° W',
                'departamento'  => 'Caldas',
                'municipio'     => 'Villamaría',
                'estado'        => 'inactivo',
                'cuenta_bancaria' => null,
            ],
        ];

        $caficultoresCreados = [];
        foreach ($nuevosCaficultores as $data) {
            $caficultoresCreados[$data['email']] = User::firstOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password'          => Hash::make('demo1234'),
                    'role_id'           => $rolCaficultor->id,
                    'email_verified_at' => $data['estado'] !== 'pendiente' ? now() : null,
                    'created_at'        => now()->subDays(rand(5, 90)),
                ])
            );
        }

        // ─── NUEVOS COMPRADORES ──────────────────────────────────────────────────
        $nuevosCompradores = [

            // ── ACTIVO ────────────────────────────────────────────────────────────
            [
                'name'           => 'Lina María Guzmán Zapata',
                'email'          => 'lina.guzman@cafetrace.demo',
                'telefono'       => '3163456789',
                'documento'      => '53456789',
                'direccion'      => 'Calle 72 # 15-30, Chapinero, Bogotá',
                'nombre_empresa' => 'Café Especial La Candelaria',
                'nit'            => '900999111-5',
                'tipo_comprador' => 'cafeteria',
                'estado'         => 'activo',
            ],

            // ── PENDIENTES ────────────────────────────────────────────────────────
            [
                'name'           => 'Arturo González Mejía',
                'email'          => 'arturo.gonzalez@cafetrace.demo',
                'telefono'       => '3178901234',
                'documento'      => '11234567',
                'direccion'      => 'Carrera 13 # 82-18, Bogotá',
                'nombre_empresa' => 'Distribuciones Andina Coffee S.A.S.',
                'nit'            => '901111222-6',
                'tipo_comprador' => 'tostador',
                'estado'         => 'pendiente',
            ],
            [
                'name'           => 'Roberto Carlos Díaz Vargas',
                'email'          => 'roberto.diaz@cafetrace.demo',
                'telefono'       => '3124678901',
                'documento'      => '80345678',
                'direccion'      => 'Avenida El Dorado # 90-10, Fontibón, Bogotá',
                'nombre_empresa' => 'Coffee Traders International Colombia',
                'nit'            => '890222333-7',
                'tipo_comprador' => 'exportador',
                'estado'         => 'pendiente',
            ],
            [
                'name'           => 'Patricia Elena Niño Torres',
                'email'          => 'patricia.nino@cafetrace.demo',
                'telefono'       => '3197890123',
                'documento'      => '52901234',
                'direccion'      => 'Calle 5 # 12-44, Bucaramanga',
                'nombre_empresa' => 'Tostadores del Norte S.A.S.',
                'nit'            => '900444555-8',
                'tipo_comprador' => 'tostador',
                'estado'         => 'pendiente',
            ],
            [
                'name'           => 'Diego Armando Carvajal Peña',
                'email'          => 'diego.carvajal@cafetrace.demo',
                'telefono'       => '3050123456',
                'documento'      => '1045678901',
                'direccion'      => 'Avenida 6N # 28-15, Cali',
                'nombre_empresa' => 'Origen Cafetero Cali',
                'nit'            => '900888777-9',
                'tipo_comprador' => 'cafeteria',
                'estado'         => 'pendiente',
            ],

            // ── INACTIVO ──────────────────────────────────────────────────────────
            [
                'name'           => 'David Hernán Montoya Caro',
                'email'          => 'david.montoya@cafetrace.demo',
                'telefono'       => '3161234567',
                'documento'      => '1078901234',
                'direccion'      => 'Carrera 3 # 10-22, Pereira',
                'nombre_empresa' => 'Barista Central Pereira',
                'nit'            => '901777888-0',
                'tipo_comprador' => 'cafeteria',
                'estado'         => 'inactivo',
            ],
        ];

        $compradoresCreados = [];
        foreach ($nuevosCompradores as $data) {
            $compradoresCreados[$data['email']] = User::firstOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password'          => Hash::make('demo1234'),
                    'role_id'           => $rolComprador->id,
                    'email_verified_at' => $data['estado'] !== 'pendiente' ? now() : null,
                    'created_at'        => now()->subDays(rand(2, 60)),
                ])
            );
        }

        // ─── NUEVOS LOTES (solo de caficultores activos nuevos) ──────────────────
        $anaLucia = $caficultoresCreados['ana.mejia@cafetrace.demo'];
        $rosaElena = $caficultoresCreados['rosa.vargas@cafetrace.demo'];

        $nuevosLotes = [
            [
                'caficultor'         => $anaLucia,
                'codigo_lote'        => 'TAB-Val-20260105-011',
                'variedad'           => 'Tabi',
                'peso_kg'            => 195.00,
                'peso_disponible'    => 195.00,
                'altura_msnm'        => 1720,
                'fecha_cosecha'      => '2026-01-05',
                'fecha_despulpado'   => '2026-01-06',
                'fecha_fermentacion' => '2026-01-09',
                'fecha_lavado'       => '2026-01-10',
                'fecha_secado'       => '2026-01-23',
                'es_organico'        => true,
                'comercio_justo'     => true,
                'puntaje_calidad'    => 86,
                'precio_por_kg'      => 15800.00,
                'estado'             => 'disponible',
                'descripcion'        => 'Variedad Tabi del Valle del Cauca, proceso lavado con fermentación prolongada 48h. Perfil dulce con notas a uva pasa, miel de abeja y nuez de macadamia.',
            ],
            [
                'caficultor'         => $anaLucia,
                'codigo_lote'        => 'COL-Val-20251230-012',
                'variedad'           => 'Colombia',
                'peso_kg'            => 280.00,
                'peso_disponible'    => 280.00,
                'altura_msnm'        => 1680,
                'fecha_cosecha'      => '2025-12-30',
                'fecha_despulpado'   => '2025-12-31',
                'fecha_fermentacion' => '2026-01-02',
                'fecha_lavado'       => '2026-01-03',
                'fecha_secado'       => '2026-01-16',
                'es_organico'        => false,
                'comercio_justo'     => true,
                'puntaje_calidad'    => 81,
                'precio_por_kg'      => 12500.00,
                'estado'             => 'disponible',
                'descripcion'        => 'Colombia variedad del Valle del Cauca, cosecha de fin de año, proceso semi-lavado. Taza limpia con acidez media y notas achocolatadas.',
            ],
            [
                'caficultor'         => $rosaElena,
                'codigo_lote'        => 'CAS-Hui-20260115-013',
                'variedad'           => 'Castillo',
                'peso_kg'            => 340.00,
                'peso_disponible'    => 340.00,
                'altura_msnm'        => 1830,
                'fecha_cosecha'      => '2026-01-15',
                'fecha_despulpado'   => '2026-01-16',
                'fecha_fermentacion' => '2026-01-18',
                'fecha_lavado'       => '2026-01-19',
                'fecha_secado'       => '2026-02-01',
                'es_organico'        => true,
                'comercio_justo'     => false,
                'puntaje_calidad'    => 84,
                'precio_por_kg'      => 13800.00,
                'estado'             => 'disponible',
                'descripcion'        => 'Castillo de las alturas de Acevedo, municipio de los mejores cafés especiales del Huila. Proceso lavado, notas a ciruela, cacao y caramelo.',
            ],
            [
                'caficultor'         => $rosaElena,
                'codigo_lote'        => 'CAT-Hui-20251205-014',
                'variedad'           => 'Caturra',
                'peso_kg'            => 140.00,
                'peso_disponible'    => 60.00,
                'altura_msnm'        => 1800,
                'fecha_cosecha'      => '2025-12-05',
                'fecha_despulpado'   => '2025-12-06',
                'fecha_fermentacion' => '2025-12-08',
                'fecha_lavado'       => '2025-12-09',
                'fecha_secado'       => '2025-12-22',
                'es_organico'        => false,
                'comercio_justo'     => true,
                'puntaje_calidad'    => 82,
                'precio_por_kg'      => 13000.00,
                'estado'             => 'en_proceso',
                'descripcion'        => 'Caturra de Acevedo a 1800 msnm, lote en proceso de venta. Acidez cítrica intensa, cuerpo ligero, ideal para filter coffee.',
            ],
        ];

        $lotesCreados = [];
        foreach ($nuevosLotes as $def) {
            $caficultor = $def['caficultor'];
            unset($def['caficultor']);

            $lote = LoteCafe::firstOrCreate(
                ['codigo_lote' => $def['codigo_lote']],
                array_merge($def, [
                    'caficultor_id'             => $caficultor->id,
                    'hash_blockchain'           => '0x' . hash('sha256', $def['codigo_lote'] . $caficultor->email),
                    'fecha_registro_blockchain' => now()->subDays(rand(1, 30)),
                ])
            );
            $lotesCreados[$def['codigo_lote']] = $lote;
        }

        // ─── NUEVAS TRANSACCIONES ────────────────────────────────────────────────
        // Compradores existentes
        $sofia    = User::where('email', 'sofia.herrera@cafetrace.demo')->first();
        $andres   = User::where('email', 'andres.salazar@cafetrace.demo')->first();
        $maria    = User::where('email', 'maria.botero@cafetrace.demo')->first();
        $juanpa   = User::where('email', 'juanpablo.restrepo@cafetrace.demo')->first();
        $linaG    = $compradoresCreados['lina.guzman@cafetrace.demo'];

        // Lotes existentes relevantes
        $loteTabi    = $lotesCreados['TAB-Val-20260105-011'];
        $loteCOLVal  = $lotesCreados['COL-Val-20251230-012'];
        $loteCASHui  = $lotesCreados['CAS-Hui-20260115-013'];
        $loteCATHui  = $lotesCreados['CAT-Hui-20251205-014'];
        $loteGeisha  = LoteCafe::where('codigo_lote', 'GEI-Ant-20260110-004')->first();
        $loteTipNar  = LoteCafe::where('codigo_lote', 'Tí-Nar-20260125-007')->first();

        $nuevasTx = [];

        // 1. Lina (activa) compra Tabi de Ana Lucía — completada con calificación
        if ($sofia && $loteTabi) {
            $nuevasTx[] = [
                'comprador'   => $sofia,
                'lote'        => $loteTabi,
                'cantidad_kg' => 80.00,
                'estado'      => 'completada',
                'metodo_pago' => 'transferencia',
                'referencia'  => 'TRF-2026-0003811',
                'notas_c'     => 'Necesitamos este Tabi para nuestra línea signature de verano.',
                'notas_cafe'  => 'Lote enviado completo, documentación adjunta.',
                'calif'       => 5,
                'comentario'  => 'Increíble variedad Tabi, nuestros clientes la están pidiendo mucho. Sin duda el mejor café que hemos comprado en la plataforma.',
                'f_confirmada' => now()->subDays(28),
                'f_entrega'    => now()->subDays(22),
                'f_completa'   => now()->subDays(18),
            ];
        }

        // 2. Lina compra Colombia de Ana Lucía — en proceso
        if ($linaG && $loteCOLVal) {
            $nuevasTx[] = [
                'comprador'   => $linaG,
                'lote'        => $loteCOLVal,
                'cantidad_kg' => 100.00,
                'estado'      => 'en_proceso',
                'metodo_pago' => 'pse',
                'referencia'  => 'PSE-20260201-11234',
                'notas_c'     => 'Para nuestro espresso de la semana, confirmar fecha de entrega.',
                'notas_cafe'  => 'Preparando el lote, listo para despacho esta semana.',
                'calif'       => null,
                'comentario'  => null,
                'f_confirmada' => now()->subDays(8),
                'f_entrega'    => null,
                'f_completa'   => null,
            ];
        }

        // 3. Andrés compra Castillo de Acevedo — confirmada
        if ($andres && $loteCASHui) {
            $nuevasTx[] = [
                'comprador'   => $andres,
                'lote'        => $loteCASHui,
                'cantidad_kg' => 90.00,
                'estado'      => 'confirmada',
                'metodo_pago' => 'transferencia',
                'referencia'  => 'TRF-2026-0005992',
                'notas_c'     => 'Para el menú de cafés especiales de febrero. Confirmar origen con certificado.',
                'notas_cafe'  => null,
                'calif'       => null,
                'comentario'  => null,
                'f_confirmada' => now()->subDays(5),
                'f_entrega'    => null,
                'f_completa'   => null,
            ];
        }

        // 4. Juan Pablo compra Caturra Acevedo — pendiente
        if ($juanpa && $loteCATHui) {
            $nuevasTx[] = [
                'comprador'   => $juanpa,
                'lote'        => $loteCATHui,
                'cantidad_kg' => 60.00,
                'estado'      => 'pendiente',
                'metodo_pago' => 'efectivo',
                'referencia'  => null,
                'notas_c'     => 'Pedido para nuestra tienda del centro de Armenia.',
                'notas_cafe'  => null,
                'calif'       => null,
                'comentario'  => null,
                'f_confirmada' => null,
                'f_entrega'    => null,
                'f_completa'   => null,
            ];
        }

        // 5. María (exportadora) compra Geisha — confirmada alta prioridad
        if ($maria && $loteGeisha) {
            $nuevasTx[] = [
                'comprador'   => $maria,
                'lote'        => $loteGeisha,
                'cantidad_kg' => 50.00,
                'estado'      => 'confirmada',
                'metodo_pago' => 'transferencia',
                'referencia'  => 'EXP-INT-2026-0000341',
                'notas_c'     => 'Destino: Japón. Se requiere puntuación SCA mínima 90 puntos y certificado de exportación.',
                'notas_cafe'  => null,
                'calif'       => null,
                'comentario'  => null,
                'f_confirmada' => now()->subDays(2),
                'f_entrega'    => null,
                'f_completa'   => null,
            ];
        }

        // 6. Sofía compra Típica de Nariño — completada con calificación baja
        if ($sofia && $loteTipNar) {
            $nuevasTx[] = [
                'comprador'   => $sofia,
                'lote'        => $loteTipNar,
                'cantidad_kg' => 40.00,
                'estado'      => 'completada',
                'metodo_pago' => 'pse',
                'referencia'  => 'PSE-20260210-89001',
                'notas_c'     => 'Lote para prueba de perfil Nariño en nuestra mezcla signature.',
                'notas_cafe'  => 'Lote despachado. Incluye ficha de catación y certificado orgánico.',
                'calif'       => 4,
                'comentario'  => 'Muy buen café, la acidez brillante de Nariño es perfecta para nuestro blend. Proceso de coordinación un poco lento pero el producto compensó.',
                'f_confirmada' => now()->subDays(20),
                'f_entrega'    => now()->subDays(15),
                'f_completa'   => now()->subDays(12),
            ];
        }

        foreach ($nuevasTx as $def) {
            $precioKg   = $def['lote']->precio_por_kg;
            $total      = round($precioKg * $def['cantidad_kg'], 2);
            $comision   = Transaccion::calcularComision($total);
            $totalCafic = round($total - $comision, 2);

            Transaccion::firstOrCreate(
                [
                    'comprador_id' => $def['comprador']->id,
                    'lote_id'      => $def['lote']->id,
                    'cantidad_kg'  => $def['cantidad_kg'],
                ],
                [
                    'codigo_transaccion'      => Transaccion::generarCodigo(),
                    'caficultor_id'           => $def['lote']->caficultor_id,
                    'precio_por_kg'           => $precioKg,
                    'precio_total'            => $total,
                    'comision_plataforma'     => $comision,
                    'total_caficultor'        => $totalCafic,
                    'estado'                  => $def['estado'],
                    'metodo_pago'             => $def['metodo_pago'],
                    'referencia_pago'         => $def['referencia'],
                    'notas_comprador'         => $def['notas_c'],
                    'notas_caficultor'        => $def['notas_cafe'],
                    'calificacion'            => $def['calif'],
                    'comentario_calificacion' => $def['comentario'],
                    'fecha_confirmacion'      => $def['f_confirmada'],
                    'fecha_entrega'           => $def['f_entrega'],
                    'fecha_completada'        => $def['f_completa'],
                ]
            );
        }
    }
}
