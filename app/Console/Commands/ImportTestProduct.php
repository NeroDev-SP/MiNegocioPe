<?php

namespace App\Console\Commands;

use App\Models\Store;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportTestProduct extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-test-product';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Importa el producto de prueba con imágenes remotas';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando importación de producto de prueba...');

        // 1. Obtener la tienda (Asumimos la primera o por slug)
        /** @var \App\Models\Store */
        $store = Store::firstOrFail();
        $this->info("Usando tienda: {$store->name}");

        // 2. Definir datos del producto
        $productData = [
            'name' => 'Polo Premium Exclusivo',
            'price' => 59.90,
            'stock' => 100,
            'notes' => '100% Algodón Pima, disponible en S, M, L.',
            'sku' => 'POLO-TEST-001',
            'is_active' => true,
        ];

        // 3. Crear Producto
        $product = $store->products()->create($productData);
        $this->info("Producto creado: {$product->name} (ID: {$product->id})");

        // 4. URLs de imágenes (Proporcionadas por el usuario)
        $imageUrls = [
            'https://i.ibb.co/xtdh5hTk/polo1.jpg',
            'https://i.ibb.co/Lh2yJxYB/polo2.jpg',
            'https://i.ibb.co/PvTxf2ZF/polo3.jpg'
        ];

        // 5. Descargar y Guardar Imágenes
        foreach ($imageUrls as $index => $url) {
            $this->info("Descargando imagen: {$url}...");

            try {
                $response = Http::get($url);

                if ($response->successful()) {
                    // Generar nombre archivo único
                    $extension = pathinfo($url, PATHINFO_EXTENSION) ?: 'jpg';
                    $filename = 'products/' . Str::random(40) . '.' . $extension;

                    // GUARDAR FÍSICAMENTE (Storage::put)
                    // Esto usa el disco 'public' -> storage/app/public/products
                    Storage::disk('public')->put($filename, $response->body());

                    // Guardar en BD (Solo path)
                    $product->images()->create([
                        'path' => $filename,
                        'position' => $index + 1,
                    ]);

                    $this->info("Imagen guardada en: {$filename}");
                } else {
                    $this->error("Error descargando {$url}: " . $response->status());
                }
            } catch (\Exception $e) {
                $this->error("Excepción: " . $e->getMessage());
            }
        }

        $this->info('¡Proceso completado correctamente!');
    }
}
