<x-layouts.app>
    <div class="w-full max-w-3xl mx-auto px-2 sm:px-4 py-4">

        <!-- Breadcrumb & Header -->
        <div class="mb-6">
            <nav class="flex items-center gap-2 text-xs text-zinc-500 mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.categories.index') }}" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors">Categorías</a>
                <span>/</span>
                <span class="text-zinc-900 dark:text-zinc-100 font-medium">Editar #{{ $category->id }}</span>
            </nav>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">
                Editar Categoría: {{ $category->name }}
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">
                Actualiza el nombre, descripción, orden o foto de esta colección.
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

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs space-y-5">
                <h2 class="text-base font-bold text-zinc-900 dark:text-zinc-100 border-b border-zinc-100 dark:border-zinc-800 pb-3 flex items-center gap-2">
                    <span class="size-6 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xs">1</span>
                    Datos de la Categoría
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Name -->
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Nombre de la Categoría *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <!-- Slug -->
                    <div>
                        <label for="slug" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Identificador / Slug URL *</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}" required class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 font-mono text-xs">
                        <span class="text-[11px] text-zinc-400 mt-1 block">Si cambias el slug, los productos asignados se actualizarán automáticamente.</span>
                    </div>

                    <!-- Order -->
                    <div>
                        <label for="order" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Orden de Visualización</label>
                        <input type="number" name="order" id="order" value="{{ old('order', $category->order) }}" min="1" max="999" class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <!-- Subtitle -->
                    <div class="sm:col-span-2">
                        <label for="subtitle" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Subtítulo Descriptivo</label>
                        <input type="text" name="subtitle" id="subtitle" value="{{ old('subtitle', $category->subtitle) }}" class="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>
                </div>
            </div>

            <!-- 2. Image Card -->
            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs space-y-5">
                <h2 class="text-base font-bold text-zinc-900 dark:text-zinc-100 border-b border-zinc-100 dark:border-zinc-800 pb-3 flex items-center gap-2">
                    <span class="size-6 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xs">2</span>
                    Imagen Representativa (Banner / Tarjeta)
                </h2>

                <div class="space-y-4">
                    @if ($category->image)
                        <div class="flex items-center gap-4 p-3 rounded-lg bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-200 dark:border-zinc-700">
                            <div class="w-24 h-16 rounded overflow-hidden bg-zinc-200 dark:bg-zinc-700 shrink-0">
                                <img src="{{ \App\Models\Product::resolveImageUrl($category->image) }}" alt="{{ $category->name }}" class="size-full object-cover" onerror="this.onerror=null;this.src='{{ \App\Models\Product::resolveImageUrl('images/logo-dark.png') }}';">
                            </div>
                            <div class="text-xs">
                                <p class="font-semibold text-zinc-800 dark:text-zinc-200">Foto Actual</p>
                                <p class="text-zinc-500 font-mono text-[11px] truncate max-w-sm">{{ $category->image }}</p>
                            </div>
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-2">Reemplazar Foto (opcional)</label>
                        <input type="file" name="image_file" id="image_file" accept="image/*" class="w-full text-xs text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 dark:file:bg-zinc-800 dark:file:text-amber-400 border border-zinc-300 dark:border-zinc-700 rounded-lg cursor-pointer">
                    </div>

                    <div id="previewContainer" class="hidden">
                        <label class="block text-xs font-semibold text-zinc-500 mb-1">Nueva Vista Previa:</label>
                        <div class="w-48 h-32 rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700 bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center">
                            <img id="imgPreview" src="" alt="Previsualización" class="size-full object-cover">
                        </div>
                    </div>

                    <!-- Active Toggle -->
                    <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} class="rounded border-zinc-300 text-amber-600 focus:ring-amber-500 size-4">
                            <div>
                                <span class="text-xs font-semibold text-zinc-900 dark:text-zinc-100">Categoría Activa</span>
                                <span class="text-[11px] text-zinc-400 block">Si está desmarcada, no se mostrará a los clientes en la tienda pública.</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 text-xs font-medium text-zinc-600 dark:text-zinc-300 hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors">
                    ← Volver a Categorías
                </a>
                <button type="submit" class="px-6 py-2.5 text-xs font-semibold rounded-lg bg-amber-600 hover:bg-amber-500 text-white shadow-sm transition-colors">
                    Actualizar Categoría
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('image_file').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    const img = document.getElementById('imgPreview');
                    img.src = evt.target.result;
                    document.getElementById('previewContainer').classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-layouts.app>
