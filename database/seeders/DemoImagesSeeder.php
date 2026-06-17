<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Models\LoteCafe;
use App\Models\ImagenLote;

class DemoImagesSeeder extends Seeder
{
    // Imágenes de café reales de Unsplash (sin API key, acceso público)
    // Formato: foto directa de Unsplash con dimensiones fijas
    private array $fotosPorTipo = [
        'cosecha' => [
            'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1599639668273-3296ff87e2dc?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1611270629569-8b357cb88da9?w=800&h=600&fit=crop&auto=format',
        ],
        'cultivo' => [
            'https://images.unsplash.com/photo-1501870190084-cdf29f15ef87?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1521017432531-fbd92d768814?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1444664361762-bde65d543d0c?w=800&h=600&fit=crop&auto=format',
        ],
        'secado' => [
            'https://images.unsplash.com/photo-1497636577773-f1231844b336?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1506619216599-9d16d0903dfd?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1587049352851-8d4e89133924?w=800&h=600&fit=crop&auto=format',
        ],
        'despulpado' => [
            'https://images.unsplash.com/photo-1511537190424-bbbab87ac5eb?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1589396575653-c09c794ff6a6?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1505474751936-2c92bfc7gd50?w=800&h=600&fit=crop&auto=format',
        ],
        'fermentacion' => [
            'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1562114808-b4b33cf8c55a?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1571658735969-5b4b2d49bb65?w=800&h=600&fit=crop&auto=format',
            'https://images.unsplash.com/photo-1551030173-122aabc4489c?w=800&h=600&fit=crop&auto=format',
        ],
    ];

    // URLs de respaldo de Picsum (siempre funciona, fotos de naturaleza)
    private array $respaldo = [
        'cosecha'      => 'https://picsum.photos/seed/harvest/800/600',
        'cultivo'      => 'https://picsum.photos/seed/farm/800/600',
        'secado'       => 'https://picsum.photos/seed/drying/800/600',
        'despulpado'   => 'https://picsum.photos/seed/process/800/600',
        'fermentacion' => 'https://picsum.photos/seed/ferment/800/600',
    ];

    public function run(): void
    {
        $lotes = LoteCafe::all();
        $descargados = 0;
        $errores = 0;

        foreach ($lotes as $lote) {
            // Solo insertar si el lote aún no tiene imágenes demo
            if ($lote->imagenes()->where('descripcion', 'like', '%[demo]%')->exists()) {
                continue;
            }

            // 4 etapas del proceso para cada lote
            $etapas = [
                ['tipo' => 'cultivo',      'orden' => 1, 'desc' => 'Vista de la finca y los cafetos en producción'],
                ['tipo' => 'cosecha',      'orden' => 2, 'desc' => 'Recolección manual del café cereza maduro'],
                ['tipo' => 'despulpado',   'orden' => 3, 'desc' => 'Proceso de despulpado para separar la pulpa del grano'],
                ['tipo' => 'secado',       'orden' => 4, 'desc' => 'Secado solar en camas africanas o patio de cemento'],
            ];

            // Agregar fermentación solo para lotes orgánicos o de alta calidad
            if ($lote->es_organico || $lote->puntaje_calidad >= 85) {
                $etapas[] = ['tipo' => 'fermentacion', 'orden' => 3, 'desc' => 'Control de fermentación anaeróbica para desarrollar el perfil de sabor'];
                // Reordenar
                usort($etapas, fn($a, $b) => $a['orden'] <=> $b['orden']);
                // Renumerar
                foreach ($etapas as $k => &$e) {
                    $e['orden'] = $k + 1;
                }
                unset($e);
            }

            foreach ($etapas as $idx => $etapa) {
                $tipo = $etapa['tipo'];
                // Seleccionar URL de imagen rotando por lote_id
                $urlsDisponibles = $this->fotosPorTipo[$tipo] ?? [];
                $urlIndex = ($lote->id + $idx) % max(count($urlsDisponibles), 1);
                $url = $urlsDisponibles[$urlIndex] ?? $this->respaldo[$tipo];

                $nombreArchivo = "demo_{$tipo}.jpg";
                $rutaRelativa  = "lotes/{$lote->id}/{$nombreArchivo}";
                $rutaAbsoluta  = storage_path("app/public/{$rutaRelativa}");

                // Crear carpeta si no existe
                if (!is_dir(dirname($rutaAbsoluta))) {
                    mkdir(dirname($rutaAbsoluta), 0755, true);
                }

                // No re-descargar si ya existe el archivo físico
                if (!file_exists($rutaAbsoluta)) {
                    $exito = $this->descargarImagen($url, $rutaAbsoluta, $lote->id, $tipo);
                    if (!$exito) {
                        $errores++;
                        continue;
                    }
                    $descargados++;
                }

                // Insertar registro solo si no existe
                ImagenLote::firstOrCreate(
                    ['lote_id' => $lote->id, 'tipo' => $tipo],
                    [
                        'ruta_imagen' => $rutaRelativa,
                        'descripcion' => $etapa['desc'] . ' [demo]',
                        'orden'       => $etapa['orden'],
                    ]
                );
            }
        }

        $this->command->info("Imágenes procesadas: {$descargados} descargadas, {$errores} errores.");
    }

    private function descargarImagen(string $url, string $destino, int $loteId, string $tipo): bool
    {
        // Intento 1: URL original con cURL
        $data = $this->curlGet($url);

        // Intento 2: URL de respaldo de Picsum si la principal falló
        if (empty($data) || strlen($data) < 5000) {
            $semilla = "cafe-{$tipo}-{$loteId}";
            $urlRespaldo = "https://picsum.photos/seed/{$semilla}/800/600";
            $data = $this->curlGet($urlRespaldo);
        }

        if (empty($data) || strlen($data) < 5000) {
            return false;
        }

        file_put_contents($destino, $data);
        return true;
    }

    private function curlGet(string $url): string
    {
        if (!function_exists('curl_init')) {
            // Fallback: file_get_contents con contexto
            $ctx = stream_context_create([
                'http' => [
                    'timeout'         => 20,
                    'follow_location' => true,
                    'user_agent'      => 'Mozilla/5.0 CafeTrace-Seeder/1.0',
                ],
                'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
            ]);
            return (string) @file_get_contents($url, false, $ctx);
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 5,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 CafeTrace-Seeder/1.0',
            CURLOPT_HTTPHEADER     => ['Accept: image/jpeg,image/png,image/*'],
        ]);
        $data = (string) curl_exec($ch);
        curl_close($ch);
        return $data;
    }
}
