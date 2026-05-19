<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPartidasController extends Controller
{
    private string $table = 'poa_partidas';

    public function index(Request $request)
    {
        // TODO: crear modelo PoaPartida; por ahora consulta directa
        $q = $request->input('q');
        $partidas = DB::table($this->table)
            ->when($q, fn($qb) => $qb->where('partida', 'like', "%{$q}%")
                ->orWhere('descripcion', 'like', "%{$q}%"))
            ->orderBy('partida')
            ->paginate(20)
            ->withQueryString();

        $latestFecha = DB::table($this->table)->max('updated_at');

        return view('modulos.adm.admin_partidas.index', compact('partidas', 'latestFecha'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'partida'     => 'required|string|max:50|unique:' . $this->table,
            'presupuesto' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string|max:500',
        ]);
        DB::table($this->table)->insert(array_merge($data, ['created_at' => now(), 'updated_at' => now()]));

        return back()->with('success', 'Partida agregada correctamente.');
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'partida'     => 'required|string|max:50',
            'presupuesto' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string|max:500',
        ]);
        DB::table($this->table)->where('id', $id)->update(array_merge($data, ['updated_at' => now()]));

        return back()->with('success', 'Partida actualizada correctamente.');
    }

    public function destroy(Request $request, int $id)
    {
        $request->validate(['password' => 'required|current_password']);
        DB::table($this->table)->where('id', $id)->delete();

        return back()->with('success', 'Partida eliminada.');
    }
}
