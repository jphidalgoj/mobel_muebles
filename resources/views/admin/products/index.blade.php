<x-layouts.app>
    <div class="flex flex-col gap-6 w-full max-w-7xl mx-auto px-2 sm:px-4 py-4">

        <!-- Top Header & Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-zinc-200 dark:border-zinc-800 pb-5">
            <div>
                <div class="flex items-center gap-3">
                    <span class="text-xs font-semibold uppercase tracking-wider px-2.5 py-1 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                        Catálogo MOBEL
                    </span>
                    <span class="text-xs text-zinc-500">Mobiliario de Alta Gama</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">
                    Administrador de Productos
                </h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    Sube nuevos diseños, edita información, precios, variantes y administra el stock de tu catálogo en vivo.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-700 dark:text-zinc-300 transition-colors">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Ver Tienda en Vivo
                </a>

                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold rounded-lg bg-amber-600 hover:bg-amber-500 text-white shadow-sm transition-colors">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nuevo Producto
                </a>
            </div>
        </div>

        <!-- Success notification -->
        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 flex items-center justify-between text-emerald-800 dark:text-emerald-200 text-sm">
                <div class="flex items-center gap-3">
                    <svg class="size-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 dark:text-emerald-400 text-xs font-bold">✕</button>
            </div>
        @endif

        <!-- Quick Metrics Overview -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs flex flex-col justify-between">
                <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Total de Productos</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-zinc-900 dark:text-zinc-50">{{ $metrics['total'] }}</span>
                    <span class="text-xs text-zinc-400 font-medium">Activos en catálogo</span>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs flex flex-col justify-between">
                <span class="text-xs font-medium text-emerald-600 dark:text-emerald-400">En Stock / Disponibles</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $metrics['in_stock'] }}</span>
                    <span class="text-xs text-zinc-400 font-medium">Para cotización</span>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs flex flex-col justify-between">
                <span class="text-xs font-medium text-rose-500 dark:text-rose-400">Agotados / Bajo Pedido</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-rose-500 dark:text-rose-400">{{ $metrics['out_of_stock'] }}</span>
                    <span class="text-xs text-zinc-400 font-medium">Requieren reposición</span>
                </div>
            </div>

            <a href="{{ route('admin.categories.index') }}" class="p-4 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs flex flex-col justify-between hover:border-amber-500/50 transition-colors group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-amber-600 dark:text-amber-400">Categorías Registradas</span>
                    <span class="text-[11px] text-amber-600 dark:text-amber-400 font-semibold group-hover:underline">Gestionar →</span>
                </div>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $metrics['categories'] }}</span>
                    <span class="text-xs text-zinc-400 font-medium">Crear, editar, ordenar</span>
                </div>
            </a>
        </div>

        <!-- Christmas Seasonal Banner Control -->
        <div class="p-5 rounded-2xl border transition-all duration-300 {{ $christmasEnabled ? 'bg-gradient-to-r from-red-950/40 via-zinc-900 to-amber-950/30 border-amber-500/40 shadow-md shadow-amber-950/10' : 'bg-white dark:bg-zinc-900 border-zinc-200 dark:border-zinc-800' }}">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start sm:items-center gap-4">
                    <div class="size-12 rounded-xl flex items-center justify-center shrink-0 {{ $christmasEnabled ? 'bg-amber-500/20 text-amber-300 ring-2 ring-amber-500/30' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-400' }}">
                        <span class="text-2xl">🎄</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-bold text-zinc-900 dark:text-zinc-50">
                                Sección Especial de Navidad en la Tienda
                            </h2>
                            @if ($christmasEnabled)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                    <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    ACTIVA
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-zinc-500/10 text-zinc-600 dark:text-zinc-400 border border-zinc-500/20">
                                    <span class="size-1.5 rounded-full bg-zinc-400"></span>
                                    DESACTIVADA
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 max-w-2xl">
                            Muestra u oculta la sección estelar interactiva de Navidad al inicio de la página principal (con cuenta regresiva, estéreo de ambientes de fiesta y asesoría exclusiva). Desactívala con este botón cuando finalice la temporada festiva.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <form method="POST" action="{{ route('admin.settings.toggle-christmas') }}">
                        @csrf
                        @if ($christmasEnabled)
                            <button type="submit" class="px-4 py-2.5 text-xs font-semibold rounded-xl bg-zinc-800 hover:bg-zinc-700 text-zinc-100 border border-zinc-700 shadow-sm transition-all flex items-center gap-2">
                                <span>❄️ Desactivar Navidad</span>
                            </button>
                        @else
                            <button type="submit" class="px-4 py-2.5 text-xs font-semibold rounded-xl bg-amber-600 hover:bg-amber-500 text-white shadow-sm transition-all flex items-center gap-2">
                                <span>🎄 Activar Sección Navideña</span>
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="p-4 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs">
            <form method="GET" action="{{ route('dashboard') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                
                <!-- Search text -->
                <div class="sm:col-span-5 relative">
                    <svg class="size-4 absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre, código o modelo..." class="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                </div>

                <!-- Category Filter -->
                <div class="sm:col-span-3">
                    <select name="category" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        <option value="">Todas las categorías</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ $categorySlug === $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Stock Filter -->
                <div class="sm:col-span-2">
                    <select name="stock" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        <option value="">Todo el stock</option>
                        <option value="1" {{ $stockStatus === '1' ? 'selected' : '' }}>En Stock</option>
                        <option value="0" {{ $stockStatus === '0' ? 'selected' : '' }}>Agotados</option>
                    </select>
                </div>

                <!-- Submit & Clear Buttons -->
                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 px-3 py-2 text-xs font-medium rounded-lg bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900 hover:opacity-90 transition-opacity text-center">
                        Filtrar
                    </button>
                    @if ($search || $categorySlug || $stockStatus !== null)
                        <a href="{{ route('dashboard') }}" class="px-2.5 py-2 text-xs font-medium text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors" title="Limpiar filtros">
                            ✕
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Products Table -->
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/60 border-b border-zinc-200 dark:border-zinc-800 text-zinc-500 dark:text-zinc-400 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Producto</th>
                            <th class="py-3 px-4">Categoría</th>
                            <th class="py-3 px-4">Precio</th>
                            <th class="py-3 px-4">Variantes</th>
                            <th class="py-3 px-4">Badge</th>
                            <th class="py-3 px-4">Estado Stock</th>
                            <th class="py-3 px-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @forelse ($products as $prod)
                            <tr class="hover:bg-zinc-50/75 dark:hover:bg-zinc-800/40 transition-colors">
                                <!-- Image + Name -->
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="size-14 rounded-lg bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 overflow-hidden shrink-0 flex items-center justify-center">
                                            @if ($prod->image)
                                                <img src="{{ \App\Models\Product::resolveImageUrl($prod->image) }}" alt="{{ $prod->name }}" class="size-full object-cover" onerror="this.onerror=null;this.src='{{ \App\Models\Product::resolveImageUrl('images/logo-dark.png') }}';">
                                            @else
                                                <span class="text-zinc-400 text-xs">Sin foto</span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-bold text-zinc-900 dark:text-zinc-100 text-sm truncate">
                                                {{ $prod->name }}
                                            </div>
                                            <div class="text-zinc-500 text-[11px] truncate">
                                                Código: <code class="text-zinc-400">{{ $prod->slug }}</code>
                                            </div>
                                            @if ($prod->dimensions)
                                                <div class="text-zinc-400 text-[10px] truncate max-w-xs">
                                                    📐 {{ $prod->dimensions }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Category -->
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">
                                        {{ $prod->category_label }}
                                    </span>
                                </td>

                                <!-- Price -->
                                <td class="py-3 px-4">
                                    <div class="font-bold text-zinc-900 dark:text-zinc-100 text-sm">
                                        ${{ number_format($prod->price, 2) }}
                                    </div>
                                    @if ($prod->old_price)
                                        <div class="text-zinc-400 line-through text-[11px]">
                                            ${{ number_format($prod->old_price, 2) }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Variants -->
                                <td class="py-3 px-4">
                                    @if ($prod->variants && count($prod->variants) > 0)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-medium text-amber-700 dark:text-amber-400">
                                            <span>⚡</span> {{ count($prod->variants) }} opciones
                                        </span>
                                        <div class="text-[10px] text-zinc-400">
                                            @foreach(array_slice($prod->variants, 0, 2) as $v)
                                                <div>{{ $v['title'] ?? '' }}: ${{ number_format($v['price'] ?? 0, 0) }}</div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-zinc-400 text-[11px]">Precio único</span>
                                    @endif
                                </td>

                                <!-- Badge -->
                                <td class="py-3 px-4">
                                    @if ($prod->badge)
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/25">
                                            {{ $prod->badge }}
                                        </span>
                                    @else
                                        <span class="text-zinc-400 text-[11px]">-</span>
                                    @endif
                                </td>

                                <!-- Stock toggle (1 click) -->
                                <td class="py-3 px-4">
                                    <form method="POST" action="{{ route('admin.products.toggle-stock', $prod) }}">
                                        @csrf
                                        <button type="submit" title="Haz clic para alternar stock" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold cursor-pointer transition-colors {{ $prod->in_stock ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800 hover:bg-emerald-200' : 'bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-300 dark:border-rose-800 hover:bg-rose-200' }}">
                                            <span class="size-1.5 rounded-full {{ $prod->in_stock ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                            {{ $prod->in_stock ? 'En Stock' : 'Agotado' }}
                                        </button>
                                    </form>
                                </td>

                                <!-- Actions -->
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Edit -->
                                        <a href="{{ route('admin.products.edit', $prod) }}" class="p-1.5 rounded-md hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-300 hover:text-amber-600 dark:hover:text-amber-400 transition-colors" title="Editar producto">
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <!-- Delete -->
                                        <form method="POST" action="{{ route('admin.products.destroy', $prod) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('¿Estás seguro de que deseas eliminar permanentemente el producto "' . $prod->name . '"? Esta acción no se puede deshacer.') }});" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-md hover:bg-rose-50 dark:hover:bg-rose-950/40 text-zinc-400 hover:text-rose-600 dark:hover:text-rose-400 transition-colors" title="Eliminar producto">
                                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-zinc-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg class="size-8 text-zinc-300 dark:text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                        <p class="text-sm font-medium">No se encontraron productos con los filtros seleccionados.</p>
                                        <a href="{{ route('admin.products.create') }}" class="text-xs text-amber-600 dark:text-amber-400 underline mt-1">Crear un nuevo producto</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($products->hasPages())
                <div class="p-4 border-t border-zinc-200 dark:border-zinc-800">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts.app>
