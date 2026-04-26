<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Inventario;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventario::query();

        if ($categoria = $request->input('categoria')) {
            $query->where('categoria', $categoria);
        }
        if ($request->boolean('bajo_stock')) {
            $query->bajoStock();
        }
        if ($buscar = $request->input('buscar')) {
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('sku', 'like', "%{$buscar}%");
            });
        }

        $items      = $query->orderBy('nombre')->paginate(20);
        $categorias = Inventario::distinct()->pluck('categoria');
        $alertas    = Inventario::bajoStock()->count();

        return view('modulos.adm.inventario.index', compact('items', 'categorias', 'alertas'));
    }

    public function create()
    {
        $categorias = Inventario::distinct()->pluck('categoria');

        return view('modulos.adm.inventario.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku'          => 'required|string|max:30|unique:inventario,sku',
            'nombre'       => 'required|string|max:255',
            'descripcion'  => 'nullable|string',
            'categoria'    => 'required|string|max:100',
            'unidad'       => 'required|string|max:50',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'ubicacion'    => 'nullable|string|max:100',
        ]);

        $item = Inventario::create($validated);

        if ($validated['stock_actual'] > 0) {
            MovimientoInventario::create([
                'inventario_id'   => $item->id,
                'tipo_movimiento' => 'entrada',
                'cantidad'        => $validated['stock_actual'],
                'notas'           => 'Stock inicial',
                'creado_por'      => $request->user()->id_usuario,
            ]);
        }

        return redirect()->route('ADM.Inventario.show', $item)
            ->with('success', "Artículo {$item->nombre} registrado en inventario.");
    }

    public function show(Inventario $inventario)
    {
        $movimientos = $inventario->movimientos()->with('creadoPor')
            ->orderByDesc('created_at')->paginate(20);

        return view('modulos.adm.inventario.show', compact('inventario', 'movimientos'));
    }

    public function edit(Inventario $inventario)
    {
        $categorias = Inventario::distinct()->pluck('categoria');

        return view('modulos.adm.inventario.edit', compact('inventario', 'categorias'));
    }

    public function update(Request $request, Inventario $inventario)
    {
        $validated = $request->validate([
            'nombre'       => 'required|string|max:255',
            'descripcion'  => 'nullable|string',
            'categoria'    => 'required|string|max:100',
            'unidad'       => 'required|string|max:50',
            'stock_minimo' => 'required|integer|min:0',
            'ubicacion'    => 'nullable|string|max:100',
        ]);

        $inventario->update($validated);

        return redirect()->route('ADM.Inventario.show', $inventario)
            ->with('success', 'Artículo actualizado.');
    }

    public function storeMovimiento(Request $request, Inventario $inventario)
    {
        $validated = $request->validate([
            'tipo_movimiento' => 'required|in:entrada,salida,ajuste',
            'cantidad'        => 'required|integer|min:1',
            'notas'           => 'nullable|string',
        ]);

        if ($validated['tipo_movimiento'] === 'salida' && $inventario->stock_actual < $validated['cantidad']) {
            return back()->with('error', 'Stock insuficiente para la salida.');
        }

        MovimientoInventario::create([
            'inventario_id'   => $inventario->id,
            'tipo_movimiento' => $validated['tipo_movimiento'],
            'cantidad'        => $validated['cantidad'],
            'notas'           => $validated['notas'] ?? null,
            'creado_por'      => $request->user()->id_usuario,
        ]);

        $delta = match ($validated['tipo_movimiento']) {
            'entrada'  => $validated['cantidad'],
            'salida'   => -$validated['cantidad'],
            'ajuste'   => $validated['cantidad'] - $inventario->stock_actual,
            default    => 0,
        };

        if ($validated['tipo_movimiento'] === 'ajuste') {
            $inventario->update(['stock_actual' => $validated['cantidad']]);
        } else {
            $inventario->increment('stock_actual', $delta);
        }

        return back()->with('success', 'Movimiento registrado.');
    }
}
