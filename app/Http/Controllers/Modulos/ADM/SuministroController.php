<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\ArticuloRequisicion;
use App\Models\Suministro;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SuministroController extends Controller
{
    public function index(Request $request)
    {
        $query = Suministro::query();

        if ($categoria = $request->input('categoria')) {
            $query->categoria($categoria);
        }
        if ($buscar = $request->input('buscar')) {
            $query->where(fn($q) => $q->where('nombre', 'like', "%{$buscar}%")
                ->orWhere('clave', 'like', "%{$buscar}%"));
        }
        if ($request->has('inactivos')) {
            $query->where('activo', false);
        } else {
            $query->activos();
        }

        $suministros = $query->orderBy('categoria')->orderBy('nombre')->paginate(30)->withQueryString();
        $categorias  = Suministro::distinct()->orderBy('categoria')->pluck('categoria');

        return view('modulos.adm.suministros.index', compact('suministros', 'categorias'));
    }

    public function create()
    {
        $categorias = Suministro::activos()->distinct()->orderBy('categoria')->pluck('categoria');

        return view('modulos.adm.suministros.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'clave'             => 'required|string|max:30|unique:suministros,clave',
            'nombre'            => 'required|string|max:255',
            'descripcion'       => 'nullable|string',
            'categoria'         => 'required|string|max:100',
            'unidad'            => 'required|string|max:50',
            'precio_referencia' => 'nullable|numeric|min:0',
        ]);

        $validated['clave']  = strtoupper($validated['clave']);
        $validated['activo'] = true;

        Suministro::create($validated);

        return redirect()->route('ADM.Suministros.index')
            ->with('success', "Artículo \"{$validated['nombre']}\" agregado al catálogo.");
    }

    public function edit(Suministro $suministro)
    {
        $categorias = Suministro::distinct()->orderBy('categoria')->pluck('categoria');

        return view('modulos.adm.suministros.edit', compact('suministro', 'categorias'));
    }

    public function update(Request $request, Suministro $suministro)
    {
        $validated = $request->validate([
            'clave'             => "required|string|max:30|unique:suministros,clave,{$suministro->id}",
            'nombre'            => 'required|string|max:255',
            'descripcion'       => 'nullable|string',
            'categoria'         => 'required|string|max:100',
            'unidad'            => 'required|string|max:50',
            'precio_referencia' => 'nullable|numeric|min:0',
        ]);

        $validated['clave'] = strtoupper($validated['clave']);

        $suministro->update($validated);

        return redirect()->route('ADM.Suministros.index')
            ->with('success', "Artículo \"{$suministro->nombre}\" actualizado.");
    }

    public function updatePrecio(Request $request, Suministro $suministro)
    {
        $request->validate([
            'precio_referencia' => 'required|numeric|min:0',
        ]);

        $suministro->update(['precio_referencia' => $request->precio_referencia]);

        return back()->with('success', "Precio de \"{$suministro->nombre}\" actualizado a $" . number_format((float)$request->precio_referencia, 2) . '.');
    }

    public function toggleActivo(Suministro $suministro)
    {
        $suministro->update(['activo' => !$suministro->activo]);

        $accion = $suministro->activo ? 'activado' : 'desactivado';

        return back()->with('success', "Artículo \"{$suministro->nombre}\" {$accion}.");
    }

    public function quickStore(Request $request): JsonResponse
    {
        $user = auth()->user();
        $autorizado = $user->hasPermission('warehouse', 'full')
            || $user->hasPermission('clinical', 'full')
            || $user->hasPermission('medical', 'full')
            || $user->hasPermission('admissions', 'full');
        abort_if(! $autorizado, 403);

        $categorias = Suministro::CATEGORIAS;

        $validated = $request->validate([
            'clave'             => ['required', 'string', 'max:30', 'unique:suministros,clave'],
            'nombre'            => ['required', 'string', 'max:255'],
            'descripcion'       => ['nullable', 'string', 'max:1000'],
            'categoria'         => ['required', 'string', 'in:' . implode(',', $categorias)],
            'unidad'            => ['required', 'string', 'max:50'],
            'precio_referencia' => ['nullable', 'numeric', 'min:0'],
        ], [
            'clave.required'     => 'La clave es obligatoria.',
            'clave.unique'       => 'Ya existe un suministro con esa clave.',
            'clave.max'          => 'La clave no puede tener más de 30 caracteres.',
            'nombre.required'    => 'El nombre del artículo es obligatorio.',
            'categoria.required' => 'Selecciona una categoría.',
            'categoria.in'       => 'La categoría no es válida.',
            'unidad.required'    => 'La unidad de medida es obligatoria.',
        ]);

        $suministro = Suministro::create([
            'clave'             => strtoupper($validated['clave']),
            'nombre'            => $validated['nombre'],
            'descripcion'       => $validated['descripcion'] ?? null,
            'categoria'         => $validated['categoria'],
            'unidad'            => $validated['unidad'],
            'precio_referencia' => $validated['precio_referencia'] ?? null,
            'activo'            => true,
        ]);

        return response()->json([
            'success'    => true,
            'suministro' => [
                'id'                => $suministro->id,
                'clave'             => $suministro->clave,
                'nombre'            => $suministro->nombre,
                'descripcion'       => $suministro->descripcion,
                'categoria'         => $suministro->categoria,
                'unidad'            => $suministro->unidad,
                'precio_referencia' => $suministro->precio_referencia !== null
                    ? (float) $suministro->precio_referencia
                    : null,
            ],
        ], 201);
    }

    public function destroy(Suministro $suministro)
    {
        if (ArticuloRequisicion::where('suministro_id', $suministro->id)->exists()) {
            return back()->with('error', 'No se puede eliminar: tiene requisiciones asociadas. Use Desactivar en su lugar.');
        }

        $nombre = $suministro->nombre;
        $suministro->delete();

        return redirect()->route('ADM.Suministros.index')
            ->with('success', "Artículo \"{$nombre}\" eliminado.");
    }
}
