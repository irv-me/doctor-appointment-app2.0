<x-admin-layout
    title="Nuevo Ticket | MediMatch"
    :breadcrumbs="[
        [
            'name' => 'Dashboard',
            'href' => route('admin.dashboard'),
        ],
        [
            'name' => 'Soporte',
            'href' => route('admin.soporte.index'),
        ],
        [
            'name' => 'Nuevo Ticket',
        ],
    ]"
>
    <div class="max-w-3xl bg-white rounded-xl shadow-sm border border-gray-100 p-8">

        <h2 class="text-xl font-bold text-gray-800 mb-1">Reportar un problema</h2>
        <p class="text-sm text-gray-500 mb-6">
            Describe tu problema o duda y nuestro equipo de soporte se pondrá en contacto contigo.
        </p>

        <form action="{{ route('admin.soporte.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Campo: Título del problema --}}
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                    Título del problema
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror"
                    autofocus
                >
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Campo: Descripción detallada --}}
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                    Descripción detallada
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-y"
                >{{ old('description') }}</textarea>
            </div>

            {{-- Botones de acción --}}
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.soporte.index') }}"
                   class="px-5 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Cancelar
                </a>
                <button type="submit"
                        class="px-5 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                    Enviar Ticket
                </button>
            </div>
        </form>

    </div>
</x-admin-layout>
