<x-admin-layout
    title="Soporte | MediMatch"
    :breadcrumbs="[
        [
            'name' => 'Dashboard',
            'href' => route('admin.dashboard'),
        ],
        [
            'name' => 'Soporte',
        ],
    ]"
>
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.soporte.create') }}"
           class="px-5 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
            Nuevo Ticket
        </a>
    </div>

    @livewire('admin.data-tables.ticket-table')

</x-admin-layout>
