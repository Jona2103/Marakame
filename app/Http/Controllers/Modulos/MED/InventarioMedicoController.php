<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\InventarioMedico;
use App\Models\Inventario;
use App\Models\MovimientoInventarioMedico;
use Illuminate\Http\Request;

class InventarioMedicoController extends Controller
{
    private const PRESENTACIONES = [
        'Pastilla',
        'Media Pastilla',
        'Ampolleta',
        'Cápsula',
        'Jarabe',
        'Gotas',
        'Inyección',
        'Supositorio',
        'Crema/Pomada',
        'Otro'
    ];

    public function index()
    {
        $inventario = InventarioMedico::with('inventario')->orderBy('nombre')->get();
        return view('modulos.med.inventario-medico.index', compact('inventario'));
    }

    public function create()
    {
        $almacenItems = Inventario::orderBy('nombre')->get();
        $presentaciones = self::PRESENTACIONES;
        return view('modulos.med.inventario-medico.create', compact('almacenItems', 'presentaciones'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventario_id'     => 'nullable|exists:inventario,id',
            'tipo'              => 'required|in:medicamento,material_medico',
            'nombre'            => 'required|string|max:255',
            'descripcion'       => 'nullable|string',
            'presentacion'      => 'nullable|string|max:100',
            'cantidad_por_caja' => 'required|integer|min:1',
            'stock_actual'      => 'required|integer|min:0',
            'stock_minimo'      => 'required|integer|min:0',
        ]);

        $item = InventarioMedico::create($validated);

        if ($item->stock_actual > 0) {
            MovimientoInventarioMedico::create([
                'inventario_medico_id' => $item->id,
                'tipo_movimiento'      => 'entrada',
                'cantidad'             => $item->stock_actual,
                'tipo_referencia'      => 'Ajuste Inicial',
                'notas'                => 'Stock inicial al crear el registro',
                'creado_por'           => $request->user()->id_usuario,
            ]);
        }

        return redirect()->route('MED.InventarioMedico.index')
            ->with('success', 'Ítem registrado correctamente en el inventario médico.');
    }

    public function edit(InventarioMedico $InventarioMedico)
    {
        $almacenItems = Inventario::orderBy('nombre')->get();
        $presentaciones = self::PRESENTACIONES;
        return view('modulos.med.inventario-medico.edit', [
            'item' => $InventarioMedico,
            'almacenItems' => $almacenItems,
            'presentaciones' => $presentaciones
        ]);
    }

    public function update(Request $request, InventarioMedico $InventarioMedico)
    {
        $validated = $request->validate([
            'inventario_id'     => 'nullable|exists:inventario,id',
            'tipo'              => 'required|in:medicamento,material_medico',
            'nombre'            => 'required|string|max:255',
            'descripcion'       => 'nullable|string',
            'presentacion'      => 'nullable|string|max:100',
            'cantidad_por_caja' => 'required|integer|min:1',
            'stock_actual'      => 'required|integer|min:0',
            'stock_minimo'      => 'required|integer|min:0',
        ]);

        // Evitar actualizar el stock_actual directamente si queremos que sea solo por Kardex.
        // Pero para ajustes manuales en edición, comparamos y hacemos un ajuste.
        if ($InventarioMedico->stock_actual != $validated['stock_actual']) {
            $diff = $validated['stock_actual'] - $InventarioMedico->stock_actual;
            MovimientoInventarioMedico::create([
                'inventario_medico_id' => $InventarioMedico->id,
                'tipo_movimiento'      => $diff > 0 ? 'entrada' : 'salida',
                'cantidad'             => abs($diff),
                'tipo_referencia'      => 'Ajuste Manual',
                'notas'                => 'Ajuste manual desde edición de ítem',
                'creado_por'           => $request->user()->id_usuario,
            ]);
            // No hacemos el update de stock_actual porque el trigger lo hará.
            unset($validated['stock_actual']);
        }

        $InventarioMedico->update($validated);

        return redirect()->route('MED.InventarioMedico.index')
            ->with('success', 'Ítem actualizado correctamente.');
    }

    public function destroy(InventarioMedico $InventarioMedico)
    {
        $InventarioMedico->delete();

        return redirect()->route('MED.InventarioMedico.index')
            ->with('success', 'Ítem eliminado del inventario médico.');
    }

    public function kardex(InventarioMedico $InventarioMedico)
    {
        $movimientos = $InventarioMedico->movimientos()->with('creadoPor.personal')->orderByDesc('created_at')->paginate(20);
        return view('modulos.med.inventario-medico.kardex', [
            'item' => $InventarioMedico,
            'movimientos' => $movimientos
        ]);
    }

    public function storeMovimiento(Request $request, InventarioMedico $InventarioMedico)
    {
        $validated = $request->validate([
            'tipo_movimiento' => 'required|in:entrada,salida,ajuste',
            'modo_ingreso'    => 'nullable|in:unidades,cajas',
            'cantidad'        => 'required|integer|min:0',
            'notas'           => 'nullable|string|max:500',
            'paciente_id'     => 'nullable|exists:patients,id',
        ]);

        $cantidad_final = $validated['cantidad'];

        if ($validated['tipo_movimiento'] === 'entrada' && ($validated['modo_ingreso'] ?? 'unidades') === 'cajas') {
            $cantidad_final = $validated['cantidad'] * $InventarioMedico->cantidad_por_caja;
            $notas_adicionales = "Ingresado: {$validated['cantidad']} caja(s) de {$InventarioMedico->cantidad_por_caja} unid.";
            $validated['notas'] = !empty($validated['notas']) ? $validated['notas'] . ' | ' . $notas_adicionales : $notas_adicionales;
        }

        if ($validated['tipo_movimiento'] === 'salida' && $InventarioMedico->stock_actual < $cantidad_final) {
            return back()->with('error', 'Stock insuficiente para registrar esta salida.');
        }

        $referencia_id = $validated['paciente_id'] ?? null;
        $tipo_referencia = $referencia_id ? 'UsoPaciente' : 'Manual';

        MovimientoInventarioMedico::create([
            'inventario_medico_id' => $InventarioMedico->id,
            'tipo_movimiento'      => $validated['tipo_movimiento'],
            'cantidad'             => $cantidad_final,
            'tipo_referencia'      => $tipo_referencia,
            'referencia_id'        => $referencia_id,
            'notas'                => $validated['notas'] ?? ucfirst($validated['tipo_movimiento']) . ' registrada manualmente',
            'creado_por'           => $request->user()->id_usuario,
        ]);

        return back()->with('success', 'Movimiento registrado correctamente en el Kardex.');
    }
}
