<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use App\Models\Suministro;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $query = Proveedor::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('rfc', 'like', "%{$search}%")
                  ->orWhere('nombre_comercial', 'like', "%{$search}%");
            });
        }

        if ($request->input('solo_activos')) {
            $query->where('activo', true);
        }

        $proveedores = $query->orderBy('nombre')->paginate(20);

        return view('modulos.adm.proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('modulos.adm.proveedores.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'           => 'required|string|max:255',
            'nombre_comercial' => 'nullable|string|max:255',
            'rfc'              => 'required|string|max:13|unique:proveedores,rfc',
            'telefono'         => 'nullable|string|max:15',
            'email'            => 'nullable|email|max:255',
            'direccion'        => 'nullable|string|max:255',
            'ciudad'           => 'nullable|string|max:100',
            'estado'           => 'nullable|string|max:100',
            'cp'               => 'nullable|string|max:5',
            'contacto_nombre'  => 'nullable|string|max:255',
            'contacto_telefono'=> 'nullable|string|max:15',
            'banco'            => 'nullable|string|max:100',
            'clabe'            => 'nullable|string|max:18',
            'cuenta_bancaria'  => 'nullable|string|max:20',
            'notas'            => 'nullable|string',
        ]);

        $validated['creado_por'] = $request->user()->id_usuario;
        $validated['activo'] = true;

        $proveedor = Proveedor::create($validated);

        return redirect()->route('ADM.Proveedores.show', $proveedor)
            ->with('success', "Proveedor {$proveedor->nombre} registrado correctamente.");
    }

    public function show(Proveedor $proveedor)
    {
        $proveedor->load(['creadoPor', 'suministros']);

        $todosSuministros = Suministro::activos()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get(['id', 'clave', 'nombre', 'categoria', 'unidad', 'precio_referencia']);

        return view('modulos.adm.proveedores.show', compact('proveedor', 'todosSuministros'));
    }

    public function edit(Proveedor $proveedor)
    {
        return view('modulos.adm.proveedores.edit', ['proveedor' => $proveedor]);
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $validated = $request->validate([
            'nombre'           => 'required|string|max:255',
            'nombre_comercial' => 'nullable|string|max:255',
            'rfc'              => 'required|string|max:13|unique:proveedores,rfc,' . $proveedor->id,
            'telefono'         => 'nullable|string|max:15',
            'email'            => 'nullable|email|max:255',
            'direccion'        => 'nullable|string|max:255',
            'ciudad'           => 'nullable|string|max:100',
            'estado'           => 'nullable|string|max:100',
            'cp'               => 'nullable|string|max:5',
            'contacto_nombre'  => 'nullable|string|max:255',
            'contacto_telefono'=> 'nullable|string|max:15',
            'banco'            => 'nullable|string|max:100',
            'clabe'            => 'nullable|string|max:18',
            'cuenta_bancaria'  => 'nullable|string|max:20',
            'activo'           => 'boolean',
            'notas'            => 'nullable|string',
        ]);

        $validated['activo'] = $request->boolean('activo');

        $proveedor->update($validated);

        return redirect()->route('ADM.Proveedores.show', $proveedor)
            ->with('success', 'Datos del proveedor actualizados.');
    }

    public function destroy(Proveedor $proveedor)
    {
        $proveedor->delete();

        return redirect()->route('ADM.Proveedores.index')
            ->with('success', 'Proveedor eliminado del catálogo.');
    }

    public function syncSuministros(Request $request, Proveedor $proveedor)
    {
        $validated = $request->validate([
            'suministros'            => 'nullable|array',
            'suministros.*.id'       => 'required|exists:suministros,id',
            'suministros.*.precio'   => 'required|numeric|min:0',
        ]);

        $syncData = [];
        foreach (($validated['suministros'] ?? []) as $item) {
            $syncData[(int) $item['id']] = ['precio' => (float) $item['precio']];
        }

        $proveedor->suministros()->sync($syncData);

        return redirect()->route('ADM.Proveedores.show', $proveedor)
            ->with('success', 'Catálogo de suministros actualizado correctamente.');
    }
}
