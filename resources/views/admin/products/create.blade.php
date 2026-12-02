<x-layouts.app>
    <div class="w-full max-w-4xl mx-auto px-2 sm:px-4 py-4">

        <!-- Breadcrumb & Header -->
        <div class="mb-6">
            <nav class="flex items-center gap-2 text-xs text-zinc-500 mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-zinc-900 dark:text-zinc-100 font-medium">Nuevo Producto</span>
            </nav>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">
                Crear Nuevo Producto
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">
                Completa los datos del mueble para publicarlo en la tienda en línea.
            </p>
        </div>

        @if (isset($errors) && $errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-xs">
                <div class="font-bold mb-1">Por favor corrige los siguientes errores:</div>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="productForm" class="space-y-6">
            @csrf

            <!-- 1. General Info Card -->
            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs space-y-5">
                <h2 class="text-base font-bold text-zinc-900 dark:text-zinc-100 border-b border-zinc-100 dark:border-zinc-800 pb-3 flex items-center gap-2">
                    <span class="size-6 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xs">1</span>
                    Información Principal
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Name -->
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Nombre del Mueble / Modelo *</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Ej. Sala CATANIA, Comedor Gales..." required class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Categoría Principal *</label>
                        <select name="category_id" id="category_id" required class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                            <option value="">Selecciona una categoría...</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->slug }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Badge -->
                    <div>
                        <label for="badge" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Etiqueta Destacada (Badge)</label>
                        <input type="text" name="badge" id="badge" value="{{ old('badge') }}" list="badge-suggestions" placeholder="Ej. Bestseller, Colección Lujo, Exclusivo..." class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        <datalist id="badge-suggestions">
                            <option value="Bestseller">
                            <option value="Colección Lujo">
                            <option value="Exclusivo">
                            <option value="Nuevo">
                            <option value="Tendencia">
                            <option value="Versátil">
                            <option value="Espacios Cálidos">
                            <option value="Nórdico">
                            <option value="Familiar">
                        </datalist>
                    </div>

                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Precio Principal ($ USD) *</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400 font-bold">$</span>
                            <input type="number" step="0.01" min="0" name="price" id="price" value="{{ old('price') }}" placeholder="0.00" required class="w-full pl-8 pr-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        </div>
                    </div>

                    <!-- Old Price (optional) -->
                    <div>
                        <label for="old_price" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Precio Anterior Tachado (Opcional $ USD)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400 font-bold">$</span>
                            <input type="number" step="0.01" min="0" name="old_price" id="old_price" value="{{ old('old_price') }}" placeholder="0.00" class="w-full pl-8 pr-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        </div>
                    </div>

                    <!-- Dimensions -->
                    <div>
                        <label for="dimensions" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Dimensiones / Medidas</label>
                        <input type="text" name="dimensions" id="dimensions" value="{{ old('dimensions') }}" placeholder="Ej. 240 cm (Largo) x 110 cm (Ancho) x 76 cm (Alto)" class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <!-- Materials -->
                    <div>
                        <label for="materials" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Materiales & Ensambles</label>
                        <input type="text" name="materials" id="materials" value="{{ old('materials') }}" placeholder="Ej. Roble macizo curado al horno, Lino hidrófugo..." class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <!-- Description -->
                    <div class="sm:col-span-2">
                        <label for="description" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Descripción Completa</label>
                        <textarea name="description" id="description" rows="3" placeholder="Detalles del diseño, cantidad de puestos, módulos incluidos o características especiales..." class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">{{ old('description') }}</textarea>
                    </div>

                    <!-- Colors -->
                    <div class="sm:col-span-2">
                        <label for="colors_input" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Códigos de Color Hexadecimal (separados por coma)</label>
                        <input type="text" name="colors_input" id="colors_input" value="{{ old('colors_input', '#3D2E24, #CBBFA8, #1E1E1E') }}" placeholder="#3D2E24, #CBBFA8, #1E1E1E" class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        <span class="text-[11px] text-zinc-400 mt-1 block">Estos colores se mostrarán como muestras visuales en el modal de detalle del producto.</span>
                    </div>
                </div>
            </div>

            <!-- 2. Images Card -->
            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs space-y-5">
                <h2 class="text-base font-bold text-zinc-900 dark:text-zinc-100 border-b border-zinc-100 dark:border-zinc-800 pb-3 flex items-center gap-2">
                    <span class="size-6 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xs">2</span>
                    Fotografías del Mueble
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                    <!-- Main image input & preview -->
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Imagen Principal del Producto *</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed border-zinc-300 dark:border-zinc-700 rounded-xl hover:border-amber-500 transition-colors bg-zinc-50/50 dark:bg-zinc-800/30">
                            <div class="space-y-2 text-center">
                                <div id="mainImagePreviewWrap" class="hidden mb-3">
                                    <img id="mainImagePreview" src="" alt="Vista previa" class="max-h-40 mx-auto rounded-lg object-contain shadow-xs">
                                </div>
                                <svg id="mainImageSvg" class="mx-auto h-10 w-10 text-zinc-400" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <div class="text-xs text-zinc-600 dark:text-zinc-400">
                                    <label for="image_file" class="relative cursor-pointer font-bold text-amber-600 dark:text-amber-400 hover:underline">
                                        <span>Seleccionar archivo</span>
                                        <input id="image_file" name="image_file" type="file" accept="image/*" required class="sr-only" onchange="previewMainImage(this)">
                                    </label>
                                    <p class="text-[11px] text-zinc-400 mt-1">PNG, JPG o WEBP hasta 10MB</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Gallery images -->
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Galería de Ángulos Adicionales (Opcional)</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed border-zinc-300 dark:border-zinc-700 rounded-xl hover:border-amber-500 transition-colors bg-zinc-50/50 dark:bg-zinc-800/30">
                            <div class="space-y-2 text-center">
                                <div id="galleryPreviews" class="hidden mb-3 flex flex-wrap gap-2 justify-center"></div>
                                <svg class="mx-auto h-10 w-10 text-zinc-400" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <div class="text-xs text-zinc-600 dark:text-zinc-400">
                                    <label for="gallery_files" class="relative cursor-pointer font-bold text-amber-600 dark:text-amber-400 hover:underline">
                                        <span>Subir varias fotos</span>
                                        <input id="gallery_files" name="gallery_files[]" type="file" accept="image/*" multiple class="sr-only" onchange="previewGalleryImages(this)">
                                    </label>
                                    <p class="text-[11px] text-zinc-400 mt-1">Fotos de detalles, respaldos o acabados</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Dynamic Variants Builder -->
            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 pb-3">
                    <h2 class="text-base font-bold text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                        <span class="size-6 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xs">3</span>
                        Variantes / Medidas del Mueble (Opcional)
                    </h2>
                    <button type="button" onclick="addVariantRow()" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200 hover:bg-zinc-200 dark:hover:bg-zinc-700 transition-colors">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        + Agregar Variante
                    </button>
                </div>

                <p class="text-xs text-zinc-500">
                    Si el mueble tiene diferentes medidas o puestos (por ejemplo: "6 puestos: $1,590", "8 puestos: $1,920" o "3 Plazas: $1,200", "2 Plazas: $1,060"), agrégalas aquí. El cliente podrá seleccionarlas interactivamente.
                </p>

                <div id="variantsContainer" class="space-y-3">
                    <!-- Variant rows injected by JS -->
                </div>
                <input type="hidden" name="variants_json" id="variantsJsonInput" value="">
            </div>

            <!-- 4. Stock & Visibility Status -->
            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs space-y-4">
                <h2 class="text-base font-bold text-zinc-900 dark:text-zinc-100 border-b border-zinc-100 dark:border-zinc-800 pb-3 flex items-center gap-2">
                    <span class="size-6 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xs">4</span>
                    Disponibilidad & Opciones
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="flex items-start gap-3 p-3.5 rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800/40 cursor-pointer transition-colors">
                        <input type="checkbox" name="in_stock" value="1" checked class="mt-0.5 size-4 rounded text-amber-600 focus:ring-amber-500">
                        <div>
                            <div class="text-xs font-bold text-zinc-900 dark:text-zinc-100">En Stock / Disponible Inmediato</div>
                            <div class="text-[11px] text-zinc-500">El producto se muestra habilitado para cotización directa en WhatsApp.</div>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3.5 rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800/40 cursor-pointer transition-colors">
                        <input type="checkbox" name="is_featured" value="1" class="mt-0.5 size-4 rounded text-amber-600 focus:ring-amber-500">
                        <div>
                            <div class="text-xs font-bold text-zinc-900 dark:text-zinc-100">Destacar en Catálogo</div>
                            <div class="text-[11px] text-zinc-500">Aparecerá en los primeros lugares de la vista de clientes.</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Submit Button Bar -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-800">
                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold rounded-lg bg-amber-600 hover:bg-amber-500 text-white shadow-sm transition-colors flex items-center gap-2">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Publicar Producto
                </button>
            </div>
        </form>

    </div>

    <!-- Scripts for image preview and variants dynamic list -->
    <script>
        function previewMainImage(input) {
            const preview = document.getElementById('mainImagePreview');
            const wrap = document.getElementById('mainImagePreviewWrap');
            const svg = document.getElementById('mainImageSvg');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    wrap.classList.remove('hidden');
                    if (svg) svg.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewGalleryImages(input) {
            const container = document.getElementById('galleryPreviews');
            container.innerHTML = '';
            container.classList.remove('hidden');

            if (input.files) {
                Array.from(input.files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'size-12 rounded object-cover border border-zinc-200 shadow-xs';
                        container.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            }
        }

        let variants = [];

        function addVariantRow(title = '', price = '') {
            const container = document.getElementById('variantsContainer');
            const rowId = 'variant_' + Date.now() + Math.random().toString(36).substring(2, 5);

            const row = document.createElement('div');
            row.id = rowId;
            row.className = 'flex items-center gap-3 p-3 rounded-lg bg-zinc-50 dark:bg-zinc-800/60 border border-zinc-200 dark:border-zinc-700';

            row.innerHTML = `
                <div class="flex-1">
                    <input type="text" placeholder="Ej. 6 puestos, 8 puestos, 3 Plazas..." value="${title}" oninput="syncVariants()" class="v-title w-full px-3 py-1.5 text-xs rounded border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100">
                </div>
                <div class="w-36 relative">
                    <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-zinc-400 font-bold text-xs">$</span>
                    <input type="number" step="0.01" min="0" placeholder="Precio" value="${price}" oninput="syncVariants()" class="v-price w-full pl-6 pr-2 py-1.5 text-xs rounded border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100">
                </div>
                <button type="button" onclick="removeVariantRow('${rowId}')" class="p-1.5 text-zinc-400 hover:text-rose-600 transition-colors" title="Eliminar fila">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            `;

            container.appendChild(row);
            syncVariants();
        }

        function removeVariantRow(rowId) {
            const row = document.getElementById(rowId);
            if (row) {
                row.remove();
                syncVariants();
            }
        }

        function syncVariants() {
            const rows = document.querySelectorAll('#variantsContainer > div');
            const data = [];
            rows.forEach(r => {
                const title = r.querySelector('.v-title')?.value.trim();
                const price = parseFloat(r.querySelector('.v-price')?.value);
                if (title && !isNaN(price)) {
                    data.push({ title: title, price: price });
                }
            });
            document.getElementById('variantsJsonInput').value = JSON.stringify(data);
        }

        document.getElementById('productForm').addEventListener('submit', () => {
            syncVariants();
        });
    </script>
</x-layouts.app>
