<?php

namespace App\Livewire\Admin\DataTables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Builder;

class TicketTable extends DataTableComponent
{
    protected $model = Ticket::class;

    public function builder(): Builder
    {
        return Ticket::query()->with('user');
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')
                ->sortable()
                ->format(fn($value) => '#' . $value),

            Column::make('Usuario', 'user.name')
                ->sortable()
                ->searchable()
                ->format(fn($value) => $value ?? 'N/A'),

            Column::make('Título', 'title')
                ->sortable()
                ->searchable(),

            Column::make('Estado', 'status')
                ->sortable()
                ->format(function ($value) {
                    $colors = [
                        'abierto'    => 'background:#fef9c3;color:#713f12;padding:2px 10px;border-radius:9999px;font-size:0.85em;',
                        'en_proceso' => 'background:#dbeafe;color:#1e3a8a;padding:2px 10px;border-radius:9999px;font-size:0.85em;',
                        'cerrado'    => 'background:#dcfce7;color:#14532d;padding:2px 10px;border-radius:9999px;font-size:0.85em;',
                    ];
                    $labels = [
                        'abierto'    => 'Abierto',
                        'en_proceso' => 'En proceso',
                        'cerrado'    => 'Cerrado',
                    ];
                    $style = $colors[$value] ?? '';
                    $label = $labels[$value] ?? $value;
                    return "<span style=\"{$style}\">{$label}</span>";
                })
                ->html(),

            Column::make('Fecha', 'created_at')
                ->sortable()
                ->format(fn($value) => $value ? $value->format('d/m/Y H:i') : 'N/A'),
        ];
    }
}
