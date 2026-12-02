<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FullCatalogSyncSeeder extends Seeder
{
    public function run(): void
    {
        $base = public_path('images');

        // 1. Categories
        $categories = [
            'sofas' => [
                'name' => 'Salas',
                'subtitle' => 'Salas de Lujo & Modulares',
                'image' => 'images/sofa/sala_elegante_1.png',
                'order' => 1,
            ],
            'comedores' => [
                'name' => 'Comedores',
                'subtitle' => 'Maderas Nobles & Ebanistería Fina',
                'image' => 'images/comedores/Comedor_elegante_1.png',
                'order' => 2,
            ],
            'camas' => [
                'name' => 'Dormitorios',
                'subtitle' => 'Santuario de Descanso & Confort',
                'image' => 'images/camas/Dormitorio_acolchonado_1.png',
                'order' => 3,
            ],
            'accesorios' => [
                'name' => 'Sitiales',
                'subtitle' => 'Piezas de Acento Contemporáneo',
                'image' => 'images/accesorios/Sillón Teal MOBEL en Sala Moderna.png',
                'order' => 4,
            ],
            'muebles' => [
                'name' => 'Muebles & Vestidores',
                'subtitle' => 'Armarios, Vestidores y Peinadoras',
                'image' => 'images/muebles/Peinadora Mod Terra/Tocador moderno de madera y flores.png',
                'order' => 5,
            ],
            'personalizados' => [
                'name' => 'Diseños Personalizados',
                'subtitle' => 'Proyectos de Arquitectura & Espacios Comerciales',
                'image' => 'images/diseños personalizados/Proyecto Coffe shop/Bar mediterráneo con iluminación cálida.png',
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

        // 2. Base catalog items that map to multi-photo direct sets
        $baseItems = [
            // SOFAS
            [
                'category_slug' => 'sofas',
                'slug' => 'sala-catania',
                'name' => 'Sala CATANIA',
                'image' => 'images/sofa/sala_1.png',
                'gallery' => ['images/sofa/sala_1.png', 'images/sofa/sala_2.png', 'images/sofa/sala_3.png'],
                'badge' => 'Bestseller',
                'description' => 'Elegancia atemporal con tapicería importada anti-manchas, estructura de roble macizo y espuma de alta resiliencia para el máximo confort.',
                'dimensions' => '280 cm largo x 175 cm chaise x 85 cm alto',
                'materials' => 'Estructura en roble andino secado al horno, tapizado Velvet Premium hidrófugo.',
            ],
            [
                'category_slug' => 'sofas',
                'slug' => 'sala-urbana',
                'name' => 'Sala URBANA',
                'image' => 'images/sofa/sala_elegante_1.png',
                'gallery' => ['images/sofa/sala_elegante_1.png', 'images/sofa/sala_elegante_2.png', 'images/sofa/sala_elegante_3.png'],
                'badge' => 'Colección Lujo',
                'description' => 'Diseño minimalista de líneas depuradas. Ideal para departamentos modernos y penthouses que buscan amplitud visual y calidez.',
                'dimensions' => '240 cm largo x 95 cm profundidad x 80 cm alto',
                'materials' => 'Madera de laurel negro seleccionado, relleno de plumas sintéticas hipoalergénicas.',
            ],
            [
                'category_slug' => 'sofas',
                'slug' => 'sofa-nova',
                'name' => 'Sofá Cama NOVA',
                'image' => 'images/sofa/sofa_cama_1.png',
                'gallery' => ['images/sofa/sofa_cama_1.png', 'images/sofa/sofa_cama_2.png', 'images/sofa/sofa_cama_3.png'],
                'badge' => 'Versátil',
                'description' => 'Mecanismo convertible de ingeniería alemana que transforma el sofá en una cama queen-size en tres movimientos suaves.',
                'dimensions' => '210 cm largo x 90 cm fondo (abierto 160 cm x 200 cm)',
                'materials' => 'Chasis metálico reforzado con resortes pocket coil y lino belga tratado.',
            ],

            // COMEDORES
            [
                'category_slug' => 'comedores',
                'slug' => 'comedor-gales',
                'name' => 'Comedor Gales',
                'image' => 'images/comedores/Comedor_elegante_1.png',
                'gallery' => ['images/comedores/Comedor_elegante_1.png', 'images/comedores/Comedor_elegante_2.png', 'images/comedores/Comedor_elegante_3.png'],
                'badge' => 'Bestseller',
                'description' => 'Mesa de proporciones generosas con tapa en madera noble y sillas tapizadas ergonómicas diseñadas para largas sobremesas.',
                'dimensions' => '200 cm largo x 100 cm ancho x 76 cm alto (6 a 8 puestos)',
                'materials' => 'Madera sólida de seike con acabado en poliuretano mate ultra resistente.',
            ],
            [
                'category_slug' => 'comedores',
                'slug' => 'comedor-minerva-imperial',
                'name' => 'Comedor MINERVA Imperial',
                'image' => 'images/comedores/Comedor_familiar_1.png',
                'gallery' => ['images/comedores/Comedor_familiar_1.png', 'images/comedores/Comedor_familiar_2.png', 'images/comedores/Comedor_familiar_3.png'],
                'badge' => 'Familiar',
                'description' => 'Diseñado para congregar a toda la familia. Acabados suaves al tacto con bordes biselados y sillas de respaldo alto.',
                'dimensions' => '220 cm largo x 110 cm ancho x 76 cm alto (8 puestos)',
                'materials' => 'Madera maciza de colorado y tapicería en tela Bouclé europea.',
            ],
            [
                'category_slug' => 'comedores',
                'slug' => 'comedor-artica',
                'name' => 'Comedor con Mesa ÁRTICA',
                'image' => 'images/comedores/Comedor_redondo_grande_1.png',
                'gallery' => ['images/comedores/Comedor_redondo_grande_1.png', 'images/comedores/Comedor_redondo_grande_2.png', 'images/comedores/Comedor_redondo_grande_3.png'],
                'badge' => 'Vanguardia',
                'description' => 'Base escultórica central en madera y tapa circular de amplio diámetro para favorecer la interacción en veladas privadas.',
                'dimensions' => '160 cm diámetro x 76 cm alto (6 a 8 puestos)',
                'materials' => 'Pedestal en nogal ensamblado a mano con cubierta biselada anti-ralladuras.',
            ],
            [
                'category_slug' => 'comedores',
                'slug' => 'comedor-redondo-4-puestos',
                'name' => 'Comedor Redondo 4 Puestos',
                'image' => 'images/comedores/Comedor_redondo_1.png',
                'gallery' => ['images/comedores/Comedor_redondo_1.png', 'images/comedores/Comedor_redondo_2.png'],
                'badge' => 'Espacios Íntimos',
                'description' => 'Solución perfecta para comedores diarios o áreas de desayuno con acabados cálidos y sillas de silueta curva envolvente.',
                'dimensions' => '120 cm diámetro x 75 cm alto (4 puestos)',
                'materials' => 'Tapa en madera de roble natural y patas cónicas con regatones metálicos.',
            ],
            [
                'category_slug' => 'comedores',
                'slug' => 'comedor-cuadrado-4-puestos',
                'name' => 'Comedor Cuadrado de 4 Puestos',
                'image' => 'images/comedores/Comedor_cuadrado_1.png',
                'gallery' => ['images/comedores/Comedor_cuadrado_1.png', 'images/comedores/Comedor_cuadrado_2.png', 'images/comedores/Comedor_cuadrado_.png'],
                'badge' => 'Contemporáneo',
                'description' => 'Geometría pura y simetría armónica. Mesa cuadrada sólida con 4 sillas acolchadas de textura suave y gran soporte lumbar.',
                'dimensions' => '130 cm x 130 cm x 76 cm alto (4 puestos)',
                'materials' => 'Madera de eucalipto tratado al horno con lacas no tóxicas al agua.',
            ],
            [
                'category_slug' => 'comedores',
                'slug' => 'comedor-urbana',
                'name' => 'Comedor URBANA',
                'image' => 'images/comedores/Comedor_modelo_1.png',
                'gallery' => ['images/comedores/Comedor_modelo_1.png', 'images/comedores/Comedor_modelo_2.png', 'images/comedores/Comedor_modelo_3.png', 'images/comedores/Comedor_modelo_4.png'],
                'badge' => 'Lujo Moderno',
                'description' => 'Líneas arquitectónicas modernas, combinación de maderas selectas y tapicería en tono arena. Una pieza de alto impacto.',
                'dimensions' => '210 cm largo x 105 cm ancho x 76 cm alto (6 a 8 puestos)',
                'materials' => 'Tapa en madera de ébano y estructura de roble con refuerzos invisibles.',
            ],

            // CAMAS
            [
                'category_slug' => 'camas',
                'slug' => 'cama-cavendish',
                'name' => 'Cama Modelo CAVENDISH',
                'image' => 'images/camas/Dormitorio_1.png',
                'gallery' => ['images/camas/Dormitorio_1.png', 'images/camas/Dormitorio_2.png'],
                'badge' => 'Bestseller',
                'description' => 'Cabecera de gran formato enchapada en maderas nobles con iluminación indirecta cálida opcional y mesas de noche flotantes.',
                'dimensions' => 'Disponible en 2 Plazas, Queen y King Size',
                'materials' => 'Chapa de nogal americano sobre MDF marino antihumedad.',
            ],
            [
                'category_slug' => 'camas',
                'slug' => 'cama-versa',
                'name' => 'Cama Modelo VERSA',
                'image' => 'images/camas/Dormitorio_acolchonado_1.png',
                'gallery' => ['images/camas/Dormitorio_acolchonado_1.png', 'images/camas/Dormitorio_acolchonado_2.png', 'images/camas/Dormitorio_acolchonado_3.png'],
                'badge' => 'Confort Hotelero',
                'description' => 'Cabecera tapizada con capitoné geométrico moderno, acolchado de alta densidad y largueros tapizados al tono.',
                'dimensions' => 'Disponible en 2 Plazas, Queen y King Size',
                'materials' => 'Estructura en madera de roble y tapicería en microfibra aterciopelada.',
            ],
            [
                'category_slug' => 'camas',
                'slug' => 'dormitorio-master-suite',
                'name' => 'Dormitorio Master Suite',
                'image' => 'images/camas/dormitorio_master/Dormitorio_acolchonado_1.png',
                'gallery' => ['images/camas/dormitorio_master/Dormitorio_acolchonado_1.png', 'images/camas/dormitorio_master/Dormitorio_acolchonado_2.png', 'images/camas/dormitorio_master/Dormitorio_acolchonado_3.png'],
                'badge' => 'Master Suite',
                'description' => 'Conjunto completo de cama queen/king con respaldo acolchado, paneles laterales y dos mesas de noche a juego.',
                'dimensions' => 'King Size: 220 cm ancho cabecera x 215 cm largo x 130 cm alto',
                'materials' => 'Madera maciza tratada y tapicería antimanchas importada.',
            ],

            // ACCESORIOS & SITIALES
            [
                'category_slug' => 'accesorios',
                'slug' => 'sillon-teal-signature',
                'name' => 'Sillón Teal Signature MOBEL',
                'image' => 'images/accesorios/Sillón Teal MOBEL en Sala Moderna.png',
                'gallery' => ['images/accesorios/Sillón Teal MOBEL en Sala Moderna.png'],
                'badge' => 'Pieza Icónica',
                'description' => 'Butaca de autor en color turquesa profundo con botones decorativos, patas cónicas de madera y curvatura ergonómica perfecta.',
                'dimensions' => '85 cm ancho x 88 cm fondo x 92 cm alto',
                'materials' => 'Madera de guayacán blanco y tela bouclé color esmeralda / teal.',
            ],
            [
                'category_slug' => 'accesorios',
                'slug' => 'sillon-turquesa-capitone',
                'name' => 'Sillón Turquesa Capitoné Ergo',
                'image' => 'images/accesorios/Sillón turquesa MOBEL con tapizado capitoné.png',
                'gallery' => ['images/accesorios/Sillón turquesa MOBEL con tapizado capitoné.png'],
                'badge' => 'Diseño Ergonómico',
                'description' => 'Poltrona de acento para salas y dormitorios. Respaldo alto capitoné que abraza la espalda proporcionando descanso absoluto.',
                'dimensions' => '82 cm ancho x 85 cm fondo x 98 cm alto',
                'materials' => 'Estructura en laurel negro y relleno de espuma HR de 32 kg.',
            ],
            [
                'category_slug' => 'accesorios',
                'slug' => 'butaca-velvet-sage-green',
                'name' => 'Butaca Velvet Sage Green MOBEL',
                'image' => 'images/accesorios/Sillón verde MOBEL en sala acogedora.png',
                'gallery' => ['images/accesorios/Sillón verde MOBEL en sala acogedora.png'],
                'badge' => 'Tendencia 2026',
                'description' => 'Tonalidad verde salvia que aporta serenidad biofílica a cualquier rincón del hogar. Textura afelpada de gran suavidad.',
                'dimensions' => '80 cm ancho x 80 cm fondo x 85 cm alto',
                'materials' => 'Terciopelo hidrorrepelente y base en madera con regatones dorados.',
            ],
            [
                'category_slug' => 'accesorios',
                'slug' => 'sillon-beige-madera-roble',
                'name' => 'Sillón Beige en Madera Roble',
                'image' => 'images/accesorios/Sillón beige de madera en sala moderna.png',
                'gallery' => ['images/accesorios/Sillón beige de madera en sala moderna.png'],
                'badge' => 'Escandinavo',
                'description' => 'Brazos vistos en madera de roble finamente pulida y cojines desfundables en lino crudo de textura orgánica.',
                'dimensions' => '78 cm ancho x 82 cm fondo x 84 cm alto',
                'materials' => 'Madera maciza de roble y tapicería de lino natural.',
            ],
            [
                'category_slug' => 'accesorios',
                'slug' => 'sillon-lounge-beige-radiant',
                'name' => 'Sillón Lounge Beige Radiant',
                'image' => 'images/accesorios/Sillón beige bajo espejo radiante.png',
                'gallery' => ['images/accesorios/Sillón beige bajo espejo radiante.png'],
                'badge' => 'Elegancia Neutra',
                'description' => 'Silueta escultural baja, ideal para vestíbulos, esquinas de lectura o salones formales de etiqueta.',
                'dimensions' => '86 cm ancho x 86 cm fondo x 78 cm alto',
                'materials' => 'Espuma viscoelástica de memoria y chenille premium.',
            ],
            [
                'category_slug' => 'accesorios',
                'slug' => 'aparador-credenza-buffet-meson',
                'name' => 'Aparador & Credenza Buffet Mesón 180cm',
                'image' => 'images/accesorios/meson/Aparador de madera cálida en salón moderno.png',
                'gallery' => [
                    'images/accesorios/meson/Aparador de madera cálida en salón moderno.png',
                    'images/accesorios/meson/Credenza de madera en sala moderna.png'
                ],
                'badge' => 'Almacenamiento Fino',
                'description' => 'Mueble buffet de 4 puertas con detalles en listones de madera, bisagras con cierre suave y repisas internas regulables.',
                'dimensions' => '180 cm largo x 45 cm fondo x 80 cm alto',
                'materials' => 'Madera de seike y roble con herrajes Blum de origen austríaco.',
            ],

            // DISEÑOS PERSONALIZADOS - PROYECTOS ARQUITECTÓNICOS
            [
                'category_slug' => 'personalizados',
                'slug' => 'proyecto-registro-civil',
                'name' => 'Proyecto Arquitectónico Registro Civil',
                'image' => 'images/diseños personalizados/Bienvenidos al Registro Civil.png',
                'gallery' => [
                    'images/diseños personalizados/Bienvenidos al Registro Civil.png',
                    'images/diseños personalizados/Elegante Registro Civil con Flores y Tarta.png'
                ],
                'badge' => 'Espacio Institucional',
                'description' => 'Diseño, fabricación e instalación integral de mobiliario ceremonial, estrado y decoración arquitectónica para salas de matrimonio.',
                'dimensions' => 'Proyecto llave en mano a medida',
                'materials' => 'Mobiliario en maderas nobles, acabados en poliuretano blanco marfil y detalles florales.',
            ],
            [
                'category_slug' => 'personalizados',
                'slug' => 'cocina-isla-marmol-madera',
                'name' => 'Cocina de Alta Gama con Isla en Mármol & Madera',
                'image' => 'images/diseños personalizados/Cocina moderna con isla de mármol y luz cálida.png',
                'gallery' => [
                    'images/diseños personalizados/Cocina moderna con isla de mármol y luz cálida.png',
                    'images/diseños personalizados/Cocina moderna con isla de mármol y madera.png'
                ],
                'badge' => 'Residencial Lujo',
                'description' => 'Cocina arquitectónica a medida con isla de cuarzo/mármol, panelados alistonados en roble e iluminación LED perimetral.',
                'dimensions' => 'Fabricación personalizada según plano arquitectónico',
                'materials' => 'Mesones de cuarzo Calacatta, tableros hidrófugos con chapa natural de roble y guías ocultas.',
            ],
            [
                'category_slug' => 'personalizados',
                'slug' => 'cocina-grafito-iluminacion',
                'name' => 'Cocina Integral Grafito con Iluminación LED',
                'image' => 'images/diseños personalizados/Cocina moderna gris con iluminación cálida.png',
                'gallery' => [
                    'images/diseños personalizados/Cocina moderna gris con iluminación cálida.png'
                ],
                'badge' => 'Minimalismo',
                'description' => 'Cocina moderna en paleta grafito antracita mate anti-huella, nichos en madera cálida y sistemas de apertura push-to-open.',
                'dimensions' => 'Módulos a medida para proyectos residenciales',
                'materials' => 'Fórmica ultra-mate anti-huella, herrajes de extracción total y luz cálida 3000K.',
            ],
            [
                'category_slug' => 'personalizados',
                'slug' => 'escalera-escultural-almacenamiento',
                'name' => 'Escalera Escultural con Cava & Almacenamiento Iluminado',
                'image' => 'images/diseños personalizados/Escalera moderna con almacenamiento iluminado.png',
                'gallery' => [
                    'images/diseños personalizados/Escalera moderna con almacenamiento iluminado.png'
                ],
                'badge' => 'Diseño de Autor',
                'description' => 'Aprovechamiento magistral del espacio bajo escalera integrando una cava de vinos climatizada y estanterías retroiluminadas.',
                'dimensions' => 'Diseño a medida según la geometría de la vivienda',
                'materials' => 'Madera sólida de laurel, vidrio templado de 10mm y perfilería de aluminio.',
            ],
            [
                'category_slug' => 'personalizados',
                'slug' => 'interior-revestimiento-ambar',
                'name' => 'Diseño Interior & Revestimiento Lumínico Ámbar',
                'image' => 'images/diseños personalizados/Interior moderno con iluminación ámbar.png',
                'gallery' => [
                    'images/diseños personalizados/Interior moderno con iluminación ámbar.png'
                ],
                'badge' => 'Arquitectura Interior',
                'description' => 'Panelado arquitectónico en madera para vestíbulos y áreas sociales con atmósfera lumínica de calidez envolvente.',
                'dimensions' => 'Instalación mural a medida',
                'materials' => 'Paneles de madera acústica ranurada y difusores lineales indirectos.',
            ],
        ];

        // Seed base products
        $order = 1;
        foreach ($baseItems as $item) {
            $cat = $categoryModels[$item['category_slug']];
            Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $cat->id,
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'category_slug' => $item['category_slug'],
                    'category_label' => $cat->name,
                    'price' => 0.00,
                    'old_price' => null,
                    'badge' => $item['badge'] ?? 'Exclusivo',
                    'rating' => 5.0,
                    'reviews' => rand(18, 52),
                    'image' => $item['image'],
                    'gallery' => $item['gallery'],
                    'description' => $item['description'],
                    'dimensions' => $item['dimensions'],
                    'materials' => $item['materials'],
                    'colors' => ['#3D2E24', '#CBBFA8', '#1E1E1E'],
                    'variants' => [],
                    'in_stock' => true,
                    'is_featured' => ($order <= 8),
                    'order' => $order++,
                ]
            );
        }

        // 3. Scan all model directories across categories
        $dirMapping = [
            'sofas' => 'sofa',
            'comedores' => 'comedores',
            'camas' => 'camas',
            'accesorios' => 'accesorios',
            'muebles' => 'muebles',
            'personalizados' => 'diseños personalizados',
        ];

        $ignoreSubdirs = [
            'sala', 'sala_elegante', 'sofa_cama',
            'comedor_cuadrado', 'comedor_elegante', 'comedor_familiar',
            'comedor_modelo', 'comedor_redondo', 'comedor_redondo_grande',
            'dormitorio', 'dormitorio_master', 'meson'
        ];

        foreach ($dirMapping as $catSlug => $dirName) {
            $catDir = $base . DIRECTORY_SEPARATOR . $dirName;
            if (!File::isDirectory($catDir)) continue;

            $subdirs = File::directories($catDir);
            foreach ($subdirs as $subdir) {
                $folderName = basename($subdir);
                if (in_array(strtolower($folderName), $ignoreSubdirs)) {
                    continue;
                }

                $files = File::files($subdir);
                $images = [];
                foreach ($files as $file) {
                    $ext = strtolower($file->getExtension());
                    if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'])) {
                        $rel = 'images/' . $dirName . '/' . $folderName . '/' . $file->getFilename();
                        $images[] = $rel;
                    }
                }

                if (empty($images)) continue;

                // Human-friendly title
                $cleanName = preg_replace('/\s+/', ' ', trim($folderName));
                $cleanName = str_ireplace(['mod ', 'mod. '], 'Modelo ', $cleanName);
                $cleanName = str_ireplace(['comed ', 'comed. '], 'Comedor ', $cleanName);
                $cleanName = str_ireplace('csmp', 'Cosmopolitan', $cleanName);
                $cleanName = str_ireplace('2', ' II', $cleanName);
                $cleanName = str_ireplace('3', ' III', $cleanName);

                $slug = Str::slug($catSlug . '-' . $folderName);

                $existing = Product::where('slug', $slug)
                    ->orWhere('name', $cleanName)
                    ->first();

                if ($existing) {
                    $existing->update([
                        'image' => $images[0],
                        'gallery' => $images,
                        'category_id' => $categoryModels[$catSlug]->id,
                        'category_slug' => $catSlug,
                        'category_label' => $categoryModels[$catSlug]->name,
                    ]);
                    continue;
                }

                Product::create([
                    'category_id' => $categoryModels[$catSlug]->id,
                    'slug' => $slug,
                    'name' => $cleanName,
                    'category_slug' => $catSlug,
                    'category_label' => $categoryModels[$catSlug]->name,
                    'price' => 0.00,
                    'old_price' => null,
                    'badge' => 'Colección MOBEL',
                    'rating' => 5.0,
                    'reviews' => rand(12, 45),
                    'image' => $images[0],
                    'gallery' => $images,
                    'description' => "Mobiliario arquitectónico de alta gama {$cleanName}. Fabricado con maderas nobles seleccionadas, ensambles de alta precisión y acabados de autor.",
                    'dimensions' => 'Dimensiones estándar o a medida bajo pedido',
                    'materials' => 'Maderas finas secadas al horno y herrajes europeos de alta precisión',
                    'colors' => ['#3D2E24', '#CBBFA8', '#1E1E1E'],
                    'variants' => [],
                    'in_stock' => true,
                    'is_featured' => false,
                    'order' => $order++,
                ]);
            }
        }
    }
}
