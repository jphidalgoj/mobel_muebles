<x-layouts.app>
    <div class="w-full max-w-4xl mx-auto px-2 sm:px-4 py-4">

        <!-- Breadcrumb & Header -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-zinc-500 mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors">Dashboard</a>
                    <span>/</span>
                    <span class="text-zinc-900 dark:text-zinc-100 font-medium">Editar Producto</span>
                </nav>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">
                    Editar: {{ $product->name }}
                </h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    Modifica los precios, fotografías, variantes y detalles del mueble.
                </p>
            </div>

            <!-- View in shop link -->
            <a href="{{ route('home') }}#catalogo" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-700 dark:text-zinc-300 transition-colors">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Ver en la tienda
            </a>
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

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" id="productEditForm" class="space-y-6">
            @csrf
            @method('PUT')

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
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Categoría Principal *</label>
                        <select name="category_id" id="category_id" required class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (old('category_id', $product->category_id) == $cat->id || $product->category_slug == $cat->slug) ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->slug }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Badge -->
                    <div>
                        <label for="badge" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Etiqueta Destacada (Badge)</label>
                        <input type="text" name="badge" id="badge" value="{{ old('badge', $product->badge) }}" list="badge-suggestions" placeholder="Ej. Bestseller, Colección Lujo..." class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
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
                            <input type="number" step="0.01" min="0" name="price" id="price" value="{{ old('price', $product->price) }}" required class="w-full pl-8 pr-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        </div>
                    </div>

                    <!-- Old Price (optional) -->
                    <div>
                        <label for="old_price" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Precio Anterior Tachado (Opcional $ USD)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400 font-bold">$</span>
                            <input type="number" step="0.01" min="0" name="old_price" id="old_price" value="{{ old('old_price', $product->old_price) }}" placeholder="0.00" class="w-full pl-8 pr-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        </div>
                    </div>

                    <!-- Dimensions -->
                    <div>
                        <label for="dimensions" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Dimensiones / Medidas</label>
                        <input type="text" name="dimensions" id="dimensions" value="{{ old('dimensions', $product->dimensions) }}" placeholder="Ej. 240 cm x 110 cm x 76 cm" class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <!-- Materials -->
                    <div>
                        <label for="materials" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Materiales & Ensambles</label>
                        <input type="text" name="materials" id="materials" value="{{ old('materials', $product->materials) }}" placeholder="Ej. Roble macizo, Lino..." class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <!-- Description -->
                    <div class="sm:col-span-2">
                        <label for="description" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Descripción Completa</label>
                        <textarea name="description" id="description" rows="3" class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <!-- Colors -->
                    <div class="sm:col-span-2">
                        <label for="colors_input" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Códigos de Color Hexadecimal</label>
                        <input type="text" name="colors_input" id="colors_input" value="{{ old('colors_input', is_array($product->colors) ? implode(', ', $product->colors) : '') }}" class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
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
                    <!-- Main image -->
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-2">Imagen Principal Actual</label>
                        <div class="flex items-center gap-4 p-3 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/40 mb-3">
                            <img id="mainImagePreview" src="{{ \App\Models\Product::resolveImageUrl($product->image) }}" alt="{{ $product->name }}" class="size-20 rounded object-cover border border-zinc-200 dark:border-zinc-700 shrink-0 shadow-xs" onerror="this.onerror=null;this.src='{{ \App\Models\Product::resolveImageUrl('images/logo-dark.png') }}';">
                            <div class="text-xs text-zinc-500 min-w-0">
                                <span class="font-medium text-zinc-800 dark:text-zinc-200">Foto actual en servidor</span>
                                <p class="text-[11px] text-zinc-400 mt-0.5 truncate max-w-xs">{{ $product->image }}</p>
                            </div>
                        </div>

                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Reemplazar Imagen Principal (Opcional)</label>
                        <input id="image_file" name="image_file" type="file" accept="image/*" class="w-full text-xs text-zinc-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer" onchange="previewMainImage(this)">
                    </div>

                    <!-- Gallery images -->
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-2">Galería de Imágenes Actual (marca para quitar)</label>
                        <div class="flex flex-wrap gap-3 p-3 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/40 mb-3 min-h-[90px] items-center">
                            @if ($product->gallery && count($product->gallery) > 0)
                                @foreach ($product->gallery as $gImg)
                                    <label class="relative group cursor-pointer flex flex-col items-center gap-1">
                                        <input type="checkbox" name="remove_gallery[]" value="{{ $gImg }}" class="sr-only peer" onchange="this.nextElementSibling.classList.toggle('opacity-30', this.checked); this.nextElementSibling.classList.toggle('ring-2', this.checked); this.nextElementSibling.classList.toggle('ring-rose-500', this.checked);">
                                        <img src="{{ \App\Models\Product::resolveImageUrl($gImg) }}" alt="Foto galería" class="size-16 rounded object-cover border border-zinc-200 dark:border-zinc-700 shadow-xs transition-all" onerror="this.onerror=null;this.src='{{ \App\Models\Product::resolveImageUrl('images/logo-dark.png') }}';">
                                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-zinc-200 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-200 peer-checked:bg-rose-600 peer-checked:text-white">
                                            Quitar
                                        </span>
                                    </label>
                                @endforeach
                            @else
                                <span class="text-xs text-zinc-400">Sin fotos adicionales en galería</span>
                            @endif
                        </div>

                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Agregar Más Fotos a la Galería (Opcional)</label>
                        <input id="gallery_files" name="gallery_files[]" type="file" accept="image/*" multiple class="w-full text-xs text-zinc-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer" onchange="previewGalleryImages(this)">
                        <div id="galleryPreviews" class="hidden mt-3 flex flex-wrap gap-2"></div>
                    </div>
                </div>
            </div>

            <!-- 3. Dynamic Variants Builder -->
            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 pb-3">
                    <h2 class="text-base font-bold text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                        <span class="size-6 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xs">3</span>
                        Variantes / Medidas del Mueble
                    </h2>
                    <button type="button" onclick="addVariantRow()" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200 hover:bg-zinc-200 dark:hover:bg-zinc-700 transition-colors">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        + Agregar Variante
                    </button>
                </div>

                <div id="variantsContainer" class="space-y-3">
                    <!-- Variant rows loaded from existing data -->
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
                        <input type="checkbox" name="in_stock" value="1" {{ old('in_stock', $product->in_stock) ? 'checked' : '' }} class="mt-0.5 size-4 rounded text-amber-600 focus:ring-amber-500">
                        <div>
                            <div class="text-xs font-bold text-zinc-900 dark:text-zinc-100">En Stock / Disponible Inmediato</div>
                            <div class="text-[11px] text-zinc-500">El producto se muestra habilitado para cotización directa en WhatsApp.</div>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3.5 rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800/40 cursor-pointer transition-colors">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="mt-0.5 size-4 rounded text-amber-600 focus:ring-amber-500">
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
                    Guardar Cambios
                </button>
            </div>
        </form>

    </div>

    <!-- Scripts for image preview and variants dynamic list -->
    <script>
        function previewMainImage(input) {
            const preview = document.getElementById('mainImagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewGalleryImages(input) {
            const container = document.getElementById('galleryPreviews');
            if (!container) return;
            container.innerHTML = '';
            if (input.files && input.files.length > 0) {
                container.classList.remove('hidden');
                Array.from(input.files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'size-14 rounded object-cover border border-amber-400 shadow-xs';
                        container.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            } else {
                container.classList.add('hidden');
            }
        }

        const existingVariants = @json($product->variants ?: []);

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

        // Initialize existing variants
        if (existingVariants && existingVariants.length > 0) {
            existingVariants.forEach(v => {
                addVariantRow(v.title || '', v.price || '');
            });
        }

        document.getElementById('productEditForm').addEventListener('submit', () => {
            syncVariants();
        });
    </script>
</x-layouts.app>
