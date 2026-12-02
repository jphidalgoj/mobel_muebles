<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@mobel.com'],
            [
                'name' => 'Administrador MOBEL',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@movel.com'],
            [
                'name' => 'Administrador MOVEL',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Categories
        $categoriesData = [
            [
                'slug' => 'sofas',
                'name' => 'Salas',
                'subtitle' => 'Colección Lujo & Confort',
                'image' => 'images/sofa/sala_elegante_1.png',
                'order' => 1,
            ],
            [
                'slug' => 'comedores',
                'name' => 'Comedores',
                'subtitle' => 'Maderas Nobles & Alta Ebanistería',
                'image' => 'images/comedores/Comedor_elegante_1.png',
                'order' => 2,
            ],
            [
                'slug' => 'camas',
                'name' => 'Dormitorios',
                'subtitle' => 'Santuario de Descanso & Confort',
                'image' => 'images/camas/Dormitorio_acolchonado_1.png',
                'order' => 3,
            ],
            [
                'slug' => 'accesorios',
                'name' => 'Sitiales',
                'subtitle' => 'Diseño Contemporáneo & Detalles',
                'image' => 'images/accesorios/Sillón Teal MOBEL en Sala Moderna.png',
                'order' => 4,
            ],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $cData) {
            $cat = Category::updateOrCreate(['slug' => $cData['slug']], $cData);
            $categoryMap[$cData['slug']] = $cat->id;
        }

        // 3. Products Data
        $products = [
            // ==========================================
            // 1. SALAS
            // ==========================================
            [
                'slug' => 'sofa-modular',
                'name' => 'CATANIA',
                'category_slug' => 'sofas',
                'category_label' => 'Salas',
                'price' => 1880.00,
                'old_price' => null,
                'badge' => 'Bestseller',
                'rating' => 4.9,
                'reviews' => 38,
                'image' => 'images/sofa/sala_1.png',
                'gallery' => [
                    'images/sofa/sala_1.png',
                    'images/sofa/sala_2.png',
                    'images/sofa/sala_3.png'
                ],
                'description' => 'Sala esquineras de cuatro módulos + mesa central + 6 cojines decorativos modelo CATANIA',
                'dimensions' => '290 cm (Ancho) x 180 cm (Chaise) x 85 cm (Alto)',
                'materials' => 'Madera curada al horno, Lino hidrófugo antimanchas, Relleno fibra siliconada hipoalergénica',
                'colors' => ['#A8A59E', '#4A4D52', '#E2DCD5'],
                'variants' => [],
                'in_stock' => true,
                'is_featured' => true,
                'order' => 1,
            ],
            [
                'slug' => 'sofa-elegante',
                'name' => 'URBANA',
                'category_slug' => 'sofas',
                'category_label' => 'Salas',
                'price' => 1535.00,
                'old_price' => null,
                'badge' => 'Colección Lujo',
                'rating' => 5.0,
                'reviews' => 29,
                'image' => 'images/sofa/sala_elegante_1.png',
                'gallery' => [
                    'images/sofa/sala_elegante_1.png',
                    'images/sofa/sala_elegante_2.png',
                    'images/sofa/sala_elegante_3.png'
                ],
                'description' => 'Un sofá de tres puestos, un sofá de dos puestos, una poltrona, una mesa central, cinco cojines decorativos, modelo URBANA.',
                'dimensions' => '320 cm x 210 cm x 88 cm',
                'materials' => 'Estructura reforzada de roble americano, Tapicería Jacquard premium antimanchas',
                'colors' => ['#D8D0C5', '#2C2F33', '#7D6B58'],
                'variants' => [],
                'in_stock' => true,
                'is_featured' => true,
                'order' => 2,
            ],
            [
                'slug' => 'sofa-cama',
                'name' => 'NOVA',
                'category_slug' => 'sofas',
                'category_label' => 'Salas',
                'price' => 585.00,
                'old_price' => null,
                'badge' => 'Versátil',
                'rating' => 4.8,
                'reviews' => 44,
                'image' => 'images/sofa/sofa_cama_1.png',
                'gallery' => [
                    'images/sofa/sofa_cama_1.png',
                    'images/sofa/sofa_cama_2.png',
                    'images/sofa/sofa_cama_3.png'
                ],
                'description' => 'Sofá cama + tres cojines, mecanismo asistido clic-clac de apertura suave con pistones de alta duración. Se convierte en una cama Queen en menos de 10 segundos con soporte ortopédico.',
                'dimensions' => '220 cm x 95 cm x 85 cm (Abierto: 220 x 140 cm)',
                'materials' => 'Chasis de madera sólida, resortes pocket embolsados y lino transpirable',
                'colors' => ['#7A7D81', '#BEB7AC', '#3B444B'],
                'variants' => [],
                'in_stock' => true,
                'is_featured' => false,
                'order' => 3,
            ],

            // ==========================================
            // 2. COMEDORES
            // ==========================================
            [
                'slug' => 'comedor-elegante',
                'name' => 'Comedor Gales',
                'category_slug' => 'comedores',
                'category_label' => 'Comedores',
                'price' => 1590.00,
                'old_price' => null,
                'badge' => 'Bestseller',
                'rating' => 5.0,
                'reviews' => 42,
                'image' => 'images/comedores/Comedor_elegante_1.png',
                'gallery' => [
                    'images/comedores/Comedor_elegante_1.png',
                    'images/comedores/Comedor_elegante_2.png',
                    'images/comedores/Comedor_elegante_3.png'
                ],
                'description' => 'La cumbre de nuestra colección de comedor. Cubierta biselada en madera noble con acabado satinado mate y 8 sillas de respaldo envolvente tapizadas en bouclé perla.',
                'dimensions' => '240 cm (Largo) x 110 cm (Ancho) x 76 cm (Alto)',
                'materials' => 'Madera noble maciza de seike y roble, ensambles tradicionales de ebanistería',
                'colors' => ['#3D2E24', '#CBBFA8', '#1E1E1E'],
                'variants' => [
                    ['title' => '6 puestos', 'price' => 1590.00],
                    ['title' => '8 puestos', 'price' => 1920.00],
                ],
                'in_stock' => true,
                'is_featured' => true,
                'order' => 4,
            ],
            [
                'slug' => 'comedor-familiar',
                'name' => 'Comedor MINERVA',
                'category_slug' => 'comedores',
                'category_label' => 'Comedores',
                'price' => 1150.00,
                'old_price' => 1450.00,
                'badge' => 'Familiar',
                'rating' => 4.9,
                'reviews' => 35,
                'image' => 'images/comedores/Comedor_familiar_1.png',
                'gallery' => [
                    'images/comedores/Comedor_familiar_1.png',
                    'images/comedores/Comedor_familiar_2.png',
                    'images/comedores/Comedor_familiar_3.png'
                ],
                'description' => 'Diseñado para resistir la vida familiar con calidez inigualable. Tablero tratado con sellador ecológico antidesgaste y sillas ultra cómodas.',
                'dimensions' => '200 cm x 100 cm x 76 cm',
                'materials' => 'Madera maciza de laurel estacionado y textil chenille lavable',
                'colors' => ['#A4784F', '#F5EFE6'],
                'variants' => [
                    ['title' => '6 puestos', 'price' => 1150.00],
                    ['title' => '8 puestos', 'price' => 1650.00],
                ],
                'in_stock' => true,
                'is_featured' => false,
                'order' => 5,
            ],
            [
                'slug' => 'comedor-redondo-grande',
                'name' => 'Comedor con mesa ARTICA',
                'category_slug' => 'comedores',
                'category_label' => 'Comedores',
                'price' => 1670.00,
                'old_price' => null,
                'badge' => 'Exclusivo',
                'rating' => 5.0,
                'reviews' => 26,
                'image' => 'images/comedores/Comedor_redondo_grande_1.png',
                'gallery' => [
                    'images/comedores/Comedor_redondo_grande_1.png',
                    'images/comedores/Comedor_redondo_grande_2.png',
                    'images/comedores/Comedor_redondo_grande_3.png'
                ],
                'description' => 'Mesa circular de porte escultórico con base cónica central monolítica que brinda espacio total para las piernas. Ideal para cenas memorables.',
                'dimensions' => '165 cm (Diámetro) x 76 cm (Alto)',
                'materials' => 'Roble americano curado con laca poliuretano ultra mate',
                'colors' => ['#362B28', '#A3978B'],
                'variants' => [
                    ['title' => '6 puestos', 'price' => 1670.00],
                    ['title' => '8 puestos', 'price' => 2085.00],
                ],
                'in_stock' => true,
                'is_featured' => false,
                'order' => 6,
            ],
            [
                'slug' => 'comedor-redondo-bistro',
                'name' => 'Comedor redondo 4 puestos',
                'category_slug' => 'comedores',
                'category_label' => 'Comedores',
                'price' => 830.00,
                'old_price' => null,
                'badge' => 'Espacios Cálidos',
                'rating' => 4.8,
                'reviews' => 31,
                'image' => 'images/comedores/Comedor_redondo_1.png',
                'gallery' => [
                    'images/comedores/Comedor_redondo_1.png',
                    'images/comedores/Comedor_redondo_2.png',
                    'images/comedores/Comedor_modelo_4.png'
                ],
                'description' => 'Solución fluida y esbelta para departamentos o desayunadores familiares. Confort ergonómico y estética ligera que amplía visualmente la estancia.',
                'dimensions' => '125 cm (Diámetro) x 76 cm (Alto)',
                'materials' => 'Madera maciza torneada y tapicería en lino beige orgánico',
                'colors' => ['#BA9B7B', '#EDE8DF'],
                'variants' => [],
                'in_stock' => true,
                'is_featured' => false,
                'order' => 7,
            ],
            [
                'slug' => 'comedor-cuadrado',
                'name' => 'Comedor cuadrado de 4 puestos',
                'category_slug' => 'comedores',
                'category_label' => 'Comedores',
                'price' => 950.00,
                'old_price' => null,
                'badge' => 'Moderno',
                'rating' => 4.8,
                'reviews' => 22,
                'image' => 'images/comedores/Comedor_cuadrado_1.png',
                'gallery' => [
                    'images/comedores/Comedor_cuadrado_1.png',
                    'images/comedores/Comedor_cuadrado_2.png',
                    'images/comedores/Comedor_cuadrado_.png'
                ],
                'description' => 'Geometría simétrica contemporánea. Brinda una cercanía equilibrada entre todos los comensales y realza la estética de casas de estilo arquitectónico.',
                'dimensions' => '150 cm x 150 cm x 76 cm',
                'materials' => 'Estructura reforzada en madera oscura y sillas tapizadas ergonómicas',
                'colors' => ['#232323', '#C7B99D'],
                'variants' => [],
                'in_stock' => true,
                'is_featured' => false,
                'order' => 8,
            ],
            [
                'slug' => 'comedor-roble',
                'name' => 'Comedor URBANA',
                'category_slug' => 'comedores',
                'category_label' => 'Comedores',
                'price' => 1080.00,
                'old_price' => null,
                'badge' => 'Nuevo',
                'rating' => 4.9,
                'reviews' => 19,
                'image' => 'images/comedores/Comedor_modelo_1.png',
                'gallery' => [
                    'images/comedores/Comedor_modelo_1.png',
                    'images/comedores/Comedor_modelo_2.png',
                    'images/comedores/Comedor_modelo_3.png'
                ],
                'description' => 'Pureza de líneas, ensamble visible y tono roble natural que aporta luminosidad. Incluye 6 sillas ligeras y apilables de alta firmeza.',
                'dimensions' => '180 cm x 90 cm x 76 cm',
                'materials' => 'Roble europeo con recubrimiento cero VOC y textiles hidrófugos',
                'colors' => ['#C2A582', '#EDE8DF'],
                'variants' => [
                    ['title' => '6 puestos', 'price' => 1080.00],
                    ['title' => '8 puestos', 'price' => 1530.00],
                ],
                'in_stock' => true,
                'is_featured' => false,
                'order' => 9,
            ],

            // ==========================================
            // 3. DORMITORIOS
            // ==========================================
            [
                'slug' => 'cama-minimal',
                'name' => 'Cama modelo CAVENDISH',
                'category_slug' => 'camas',
                'category_label' => 'Dormitorios',
                'price' => 920.00,
                'old_price' => null,
                'badge' => 'Bestseller',
                'rating' => 5.0,
                'reviews' => 51,
                'image' => 'images/camas/Dormitorio_1.png',
                'gallery' => [
                    'images/camas/Dormitorio_1.png',
                    'images/camas/Dormitorio_2.png'
                ],
                'description' => 'Cabecero flotante horizontal con listonado continuo e iluminación indirecta cálida. Un santuario de paz, orden visual y descanso reparador.',
                'dimensions' => '210 cm (Ancho) x 215 cm (Largo) x 110 cm (Alto cabecero)',
                'materials' => 'Roble macizo secado al horno, largueros de alta carga con travesaños de acero',
                'colors' => ['#C5B8A5', '#4B433B', '#1A1A1A'],
                'variants' => [
                    ['title' => '3 Plazas', 'price' => 1160.00],
                    ['title' => '2 1/2 Plazas', 'price' => 1080.00],
                    ['title' => '2 Plazas', 'price' => 1000.00],
                    ['title' => '1 1/2 Plazas', 'price' => 920.00],
                ],
                'in_stock' => true,
                'is_featured' => true,
                'order' => 10,
            ],
            [
                'slug' => 'cama-master',
                'name' => 'Cama modelo VERSA',
                'category_slug' => 'camas',
                'category_label' => 'Dormitorios',
                'price' => 990.00,
                'old_price' => 1850.00,
                'badge' => 'Exclusivo',
                'rating' => 5.0,
                'reviews' => 43,
                'image' => 'images/camas/Dormitorio_acolchonado_1.png',
                'gallery' => [
                    'images/camas/Dormitorio_acolchonado_1.png',
                    'images/camas/Dormitorio_acolchonado_2.png',
                    'images/camas/Dormitorio_acolchonado_3.png'
                ],
                'description' => 'Cabecero extra alto acolchado en paneles geométricos tapizado en terciopelo italiano mate. Máximo confort para lectura y descanso de alta gama.',
                'dimensions' => '220 cm x 225 cm x 140 cm',
                'materials' => 'Terciopelo mate importado antiestático, espuma viscoelástica de memoria',
                'colors' => ['#AFA396', '#5C534A', '#EDEAE4'],
                'variants' => [
                    ['title' => '3 Plazas', 'price' => 1200.00],
                    ['title' => '2 1/2 Plazas', 'price' => 1130.00],
                    ['title' => '2 Plazas', 'price' => 1060.00],
                    ['title' => '1 1/2 Plazas', 'price' => 990.00],
                ],
                'in_stock' => true,
                'is_featured' => true,
                'order' => 11,
            ],

            // ==========================================
            // 4. SITIALES & AUXILIARES
            // ==========================================
            [
                'slug' => 'sitial-teal',
                'name' => 'Sillón Teal Signature MOBEL',
                'category_slug' => 'accesorios',
                'category_label' => 'Sitiales',
                'price' => 480.00,
                'old_price' => 560.00,
                'badge' => 'Icono de Marca',
                'rating' => 4.9,
                'reviews' => 47,
                'image' => 'images/accesorios/Sillón Teal MOBEL en Sala Moderna.png',
                'gallery' => [
                    'images/accesorios/Sillón Teal MOBEL en Sala Moderna.png'
                ],
                'description' => 'Sitial representativo de la identidad MOBEL. El acento cromático teal en un ángulo arquitectónico que revitaliza cualquier estancia.',
                'dimensions' => '82 cm (Ancho) x 85 cm (Profundidad) x 84 cm (Alto)',
                'materials' => 'Tapiz aterciopelado de alta densidad y base en tubo de acero electroestático negro',
                'colors' => ['#0C5D66', '#173B45', '#8CC0BA'],
                'variants' => [],
                'in_stock' => true,
                'is_featured' => true,
                'order' => 12,
            ],
            [
                'slug' => 'sitial-turquesa',
                'name' => 'Sillón Turquesa Capitoné Ergo',
                'category_slug' => 'accesorios',
                'category_label' => 'Sitiales',
                'price' => 520.00,
                'old_price' => 590.00,
                'badge' => 'Exclusivo',
                'rating' => 4.9,
                'reviews' => 31,
                'image' => 'images/accesorios/Sillón turquesa MOBEL con tapizado capitoné.png',
                'gallery' => [
                    'images/accesorios/Sillón turquesa MOBEL con tapizado capitoné.png'
                ],
                'description' => 'Respaldo envolvente con capitoné geométrico moderno. Un sillón de lectura y conversación con presencia escénica irresistible.',
                'dimensions' => '86 cm x 88 cm x 92 cm',
                'materials' => 'Espuma indeformable y tapicería antimanchas AquaClean',
                'colors' => ['#1B6B77', '#43828C'],
                'variants' => [],
                'in_stock' => true,
                'is_featured' => false,
                'order' => 13,
            ],
            [
                'slug' => 'sitial-verde',
                'name' => 'Butaca Velvet Sage Green MOBEL',
                'category_slug' => 'accesorios',
                'category_label' => 'Sitiales',
                'price' => 495.00,
                'old_price' => null,
                'badge' => 'Tendencia',
                'rating' => 4.8,
                'reviews' => 25,
                'image' => 'images/accesorios/Sillón verde MOBEL en sala acogedora.png',
                'gallery' => [
                    'images/accesorios/Sillón verde MOBEL en sala acogedora.png'
                ],
                'description' => 'Tono verde musgo relajante que conecta con la naturaleza. Ideal como pieza protagonista en esquinas de lectura o recepciones.',
                'dimensions' => '80 cm x 82 cm x 86 cm',
                'materials' => 'Base giratoria metálica y textil aterciopelado verde musgo',
                'colors' => ['#3E5A44', '#7E9F80'],
                'variants' => [],
                'in_stock' => true,
                'is_featured' => false,
                'order' => 14,
            ],
            [
                'slug' => 'sitial-beige-madera',
                'name' => 'Sillón Beige en Madera Roble',
                'category_slug' => 'accesorios',
                'category_label' => 'Sitiales',
                'price' => 460.00,
                'old_price' => 520.00,
                'badge' => 'Nórdico',
                'rating' => 4.7,
                'reviews' => 28,
                'image' => 'images/accesorios/Sillón beige de madera en sala moderna.png',
                'gallery' => [
                    'images/accesorios/Sillón beige de madera en sala moderna.png'
                ],
                'description' => 'Estructura vista de madera de fresno natural con cojines mullidos tapizados en lino beige crudo. Calidez orgánica inigualable.',
                'dimensions' => '78 cm x 84 cm x 80 cm',
                'materials' => 'Madera maciza de fresno y lino orgánico desenfundable',
                'colors' => ['#E5DDCF', '#C4B5A0'],
                'variants' => [],
                'in_stock' => true,
                'is_featured' => false,
                'order' => 15,
            ],
            [
                'slug' => 'sitial-beige-lounge',
                'name' => 'Sillón Lounge Beige Radiant',
                'category_slug' => 'accesorios',
                'category_label' => 'Sitiales',
                'price' => 510.00,
                'old_price' => null,
                'badge' => 'Diseño',
                'rating' => 4.9,
                'reviews' => 21,
                'image' => 'images/accesorios/Sillón beige bajo espejo radiante.png',
                'gallery' => [
                    'images/accesorios/Sillón beige bajo espejo radiante.png'
                ],
                'description' => 'Silueta escultórica contemporánea. Complemento perfecto para recibidores, salas de estar y dormitorios que buscan sofisticación.',
                'dimensions' => '84 cm x 86 cm x 82 cm',
                'materials' => 'Tapiz bouclé texturizado con estructura de madera maciza',
                'colors' => ['#EDE6DB', '#8B8277'],
                'variants' => [],
                'in_stock' => true,
                'is_featured' => false,
                'order' => 16,
            ],
            [
                'slug' => 'aparador-meson',
                'name' => 'Aparador & Credenza Buffet Mesón 180cm',
                'category_slug' => 'accesorios',
                'category_label' => 'Sitiales',
                'price' => 890.00,
                'old_price' => 1050.00,
                'badge' => 'Bestseller',
                'rating' => 4.9,
                'reviews' => 39,
                'image' => 'images/accesorios/Aparador de madera cálida en salón moderno.png',
                'gallery' => [
                    'images/accesorios/Aparador de madera cálida en salón moderno.png',
                    'images/accesorios/Credenza de madera en sala moderna.png'
                ],
                'description' => 'Almacenaje sofisticado con 4 puertas y repisas interiores graduables. Frontal con listonado de madera maciza y apertura push-to-open.',
                'dimensions' => '180 cm (Largo) x 45 cm (Fondo) x 78 cm (Alto)',
                'materials' => 'Chapa natural de nogal, herrajes alemanes de cierre suave y base en acero',
                'colors' => ['#825C38', '#2E2116', '#946E49'],
                'variants' => [],
                'in_stock' => true,
                'is_featured' => true,
                'order' => 17,
            ],
        ];

        foreach ($products as $pData) {
            $catId = $categoryMap[$pData['category_slug']] ?? null;
            $pData['category_id'] = $catId;
            Product::updateOrCreate(['slug' => $pData['slug']], $pData);
        }
    }
}
