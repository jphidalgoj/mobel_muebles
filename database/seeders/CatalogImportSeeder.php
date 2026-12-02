<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CatalogImportSeeder extends Seeder
{
    public function run(): void
    {
        $base = public_path('images');

        $categories = [
            'sofas' => [
                'name' => 'Salas',
                'subtitle' => 'Salas de Lujo & Modulares',
                'image' => 'images/sofa/sala_elegante_1.png',
                'dir' => 'sofa',
                'order' => 1,
            ],
            'comedores' => [
                'name' => 'Comedores',
                'subtitle' => 'Maderas Nobles & Ebanistería Fina',
                'image' => 'images/comedores/Comedor_elegante_1.png',
                'dir' => 'comedores',
                'order' => 2,
            ],
            'camas' => [
                'name' => 'Dormitorios',
                'subtitle' => 'Santuario de Descanso & Confort',
                'image' => 'images/camas/Dormitorio_acolchonado_1.png',
                'dir' => 'camas',
                'order' => 3,
            ],
            'accesorios' => [
                'name' => 'Sitiales & Mesas',
                'subtitle' => 'Piezas de Acento Contemporáneo',
                'image' => 'images/accesorios/Sillón Teal MOBEL en Sala Moderna.png',
                'dir' => 'accesorios',
                'order' => 4,
            ],
            'muebles' => [
                'name' => 'Muebles & Vestidores',
                'subtitle' => 'Armarios, Vestidores y Peinadoras',
                'image' => 'images/muebles/Peinadora Mod Terra/Tocador moderno de madera y flores.png',
                'dir' => 'muebles',
                'order' => 5,
            ],
            'personalizados' => [
                'name' => 'Diseños Personalizados',
                'subtitle' => 'Proyectos de Arquitectura & Espacios Comerciales',
                'image' => 'images/diseños personalizados/Proyecto Coffe shop/Bar mediterráneo con iluminación cálida.png',
                'dir' => 'diseños personalizados',
                'order' => 6,
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $slug => $cData) {
            $cat = Category::updateOrCreate(['slug' => $slug], [
                'name' => $cData['name'],
                'slug' => $slug,
                'subtitle' => $cData['subtitle'],
                'image' => $cData['image'],
                'order' => $cData['order'],
                'is_active' => true,
            ]);
            $categoryModels[$slug] = $cat;
        }

        // Folders to ignore because they were generated alias folders
        $ignoreFolders = [
            'sala', 'sala_elegante', 'sofa_cama',
            'comedor_cuadrado', 'comedor_elegante', 'comedor_familiar',
            'comedor_modelo', 'comedor_redondo', 'comedor_redondo_grande',
            'dormitorio', 'dormitorio_master', 'meson'
        ];

        $orderCounter = Product::max('order') ?: 20;

        foreach ($categories as $catSlug => $cData) {
            $catDir = $base . DIRECTORY_SEPARATOR . $cData['dir'];
            if (!File::isDirectory($catDir)) continue;

            $subdirs = File::directories($catDir);
            foreach ($subdirs as $subdir) {
                $folderName = basename($subdir);
                if (in_array(strtolower($folderName), $ignoreFolders)) {
                    continue;
                }

                $files = File::files($subdir);
                $images = [];
                foreach ($files as $file) {
                    $ext = strtolower($file->getExtension());
                    if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'])) {
                        // Store relative path from public/
                        $rel = 'images/' . $cData['dir'] . '/' . $folderName . '/' . $file->getFilename();
                        $images[] = $rel;
                    }
                }

                if (empty($images)) continue;

                // Human-friendly title
                $cleanName = preg_replace('/\s+/', ' ', trim($folderName));
                $cleanName = str_ireplace(['mod ', 'mod. '], 'Modelo ', $cleanName);
                $cleanName = str_ireplace(['comed ', 'comed. '], 'Comedor ', $cleanName);
                $cleanName = str_ireplace('csmp', 'Cosmopolitan', $cleanName);

                $slug = Str::slug($cleanName);
                if (!$slug) {
                    $slug = Str::slug($cData['dir'] . '-' . $folderName);
                }

                // Check if product exists
                $existing = Product::where('slug', $slug)->first();
                if ($existing) {
                    // Update gallery and image if not set
                    $existing->update([
                        'image' => $images[0],
                        'gallery' => $images,
                    ]);
                    continue;
                }

                $orderCounter++;

                Product::create([
                    'category_id' => $categoryModels[$catSlug]->id,
                    'slug' => $slug,
                    'name' => $cleanName,
                    'category_slug' => $catSlug,
                    'category_label' => $cData['name'],
                    'price' => 0.00,
                    'old_price' => null,
                    'badge' => $cData['badge'] ?? 'Exclusivo',
                    'rating' => 5.0,
                    'reviews' => rand(15, 48),
                    'image' => $images[0],
                    'gallery' => $images,
                    'description' => "Mobiliario exclusivo de alta gama {$cleanName}. Fabricado con maderas nobles seleccionadas y acabados arquitectónicos contemporáneos.",
                    'dimensions' => 'Dimensiones estándar o a medida bajo pedido',
                    'materials' => 'Maderas nobles secadas al horno y herrajes de alta precisión',
                    'colors' => ['#3D2E24', '#CBBFA8', '#1E1E1E'],
                    'variants' => [],
                    'in_stock' => true,
                    'is_featured' => false,
                    'order' => $orderCounter,
                ]);

                echo "Imported: {$cleanName} ({$catSlug}) with " . count($images) . " photo(s)\n";
            }
        }
    }
}
