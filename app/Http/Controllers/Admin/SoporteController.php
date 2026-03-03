<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SoporteController extends Controller
{
    /**
     * Muestra la lista de tickets de soporte.
     */
    public function index()
    {
        return view('admin.soporte.index');
    }

    /**
     * Muestra el formulario para crear un nuevo ticket.
     */
    public function create()
    {
        return view('admin.soporte.create');
    }

    /**
     * Guarda un nuevo ticket de soporte en la base de datos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ], [
            'title.required' => 'El título del problema es obligatorio.',
            'title.max'      => 'El título no puede superar los 255 caracteres.',
        ]);

        Ticket::create([
            'user_id'     => Auth::id(),
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status'      => 'abierto',
        ]);

        return redirect()->route('admin.soporte.index')
            ->with('swal', [
                'title' => 'Ticket enviado',
                'text'  => 'Tu ticket de soporte ha sido registrado exitosamente.',
                'icon'  => 'success',
            ]);
    }
}
