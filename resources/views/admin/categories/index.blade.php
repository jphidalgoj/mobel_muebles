<x-layouts.app>
    <div class="flex flex-col gap-6 w-full max-w-7xl mx-auto px-2 sm:px-4 py-4">

        <!-- Top Header & Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-zinc-200 dark:border-zinc-800 pb-5">
            <div>
                <nav class="flex items-center gap-2 text-xs text-zinc-500 mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors">Dashboard</a>
                    <span>/</span>
                    <span class="text-zinc-900 dark:text-zinc-100 font-medium">Categorías</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">
                    Administrador de Categorías
                </h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    Crea, organiza, edita o desactiva las colecciones y categorías de la tienda MOBEL.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold rounded-lg bg-amber-600 hover:bg-amber-500 text-white shadow-sm transition-colors">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nueva Categoría
                </a>
            </div>
        </div>

        <!-- Success / Error notification -->
        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 flex items-center justify-between text-emerald-800 dark:text-emerald-200 text-sm">
                <div class="flex items-center gap-3">
                    <svg class="size-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 dark:text-emerald-400 text-xs font-bold">✕</button>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 flex items-center justify-between text-rose-800 dark:text-rose-200 text-sm">
                <div class="flex items-center gap-3">
                    <svg class="size-5 text-rose-600 dark:text-rose-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 dark:text-rose-400 text-xs font-bold">✕</button>
            </div>
        @endif

        <!-- Categories Table -->
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/60 border-b border-zinc-200 dark:border-zinc-800 text-zinc-500 dark:text-zinc-400 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Orden</th>
                            <th class="py-3 px-4">Categoría</th>
                            <th class="py-3 px-4">Slug / Código</th>
                            <th class="py-3 px-4">Subtítulo</th>
                            <th class="py-3 px-4">Cant. Productos</th>
                            <th class="py-3 px-4">Estado</th>
                            <th class="py-3 px-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @forelse ($categories as $cat)
                            <tr class="hover:bg-zinc-50/75 dark:hover:bg-zinc-800/40 transition-colors">
                                <!-- Order -->
                                <td class="py-3 px-4 font-bold text-zinc-400">
                                    #{{ $cat->order }}
                                </td>

                                <!-- Name & Image -->
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="size-12 rounded-lg bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 overflow-hidden shrink-0 flex items-center justify-center">
                                            @if ($cat->image)
                                                <img src="{{ \App\Models\Product::resolveImageUrl($cat->image) }}" alt="{{ $cat->name }}" class="size-full object-cover" onerror="this.onerror=null;this.src='{{ \App\Models\Product::resolveImageUrl('images/logo-dark.png') }}';">
                                            @else
                                                <span class="text-zinc-400 text-xs">Sin foto</span>
                                            @endif
                                        </div>
                                        <div class="font-bold text-zinc-900 dark:text-zinc-100 text-sm">
                                            {{ $cat->name }}
                                        </div>
                                    </div>
                                </td>

                                <!-- Slug -->
                                <td class="py-3 px-4">
                                    <code class="text-xs px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300">{{ $cat->slug }}</code>
                                </td>

                                <!-- Subtitle -->
                                <td class="py-3 px-4 text-zinc-500">
                                    {{ $cat->subtitle ?: '-' }}
                                </td>

                                <!-- Products count -->
                                <td class="py-3 px-4">
                                    <a href="{{ route('dashboard', ['category' => $cat->slug]) }}" class="inline-flex items-center gap-1 font-semibold text-amber-600 dark:text-amber-400 hover:underline">
                                        {{ $cat->products_count }} productos
                                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>

                                <!-- Active status toggle -->
                                <td class="py-3 px-4">
                                    <form method="POST" action="{{ route('admin.categories.toggle-status', $cat) }}">
                                        @csrf
                                        <button type="submit" title="Haz clic para alternar visibilidad" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold cursor-pointer transition-colors {{ $cat->is_active ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800 hover:bg-emerald-200' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-500 border border-zinc-300 dark:border-zinc-700 hover:bg-zinc-200' }}">
                                            <span class="size-1.5 rounded-full {{ $cat->is_active ? 'bg-emerald-500' : 'bg-zinc-400' }}"></span>
                                            {{ $cat->is_active ? 'Activa' : 'Inactiva' }}
                                        </button>
                                    </form>
                                </td>

                                <!-- Actions -->
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.categories.edit', $cat) }}" class="p-1.5 rounded-md hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-300 hover:text-amber-600 dark:hover:text-amber-400 transition-colors" title="Editar categoría">
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        @if ($cat->products_count == 0)
                                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('¿Deseas eliminar permanentemente la categoría \'{{ $cat->name }}\'?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 rounded-md hover:bg-rose-50 dark:hover:bg-rose-950/40 text-zinc-400 hover:text-rose-600 dark:hover:text-rose-400 transition-colors" title="Eliminar categoría">
                                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @else
                                            <span class="p-1.5 text-zinc-300 dark:text-zinc-700 cursor-not-allowed" title="No se puede eliminar porque contiene productos">
                                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-zinc-400">
                                    No hay categorías registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-layouts.app>
