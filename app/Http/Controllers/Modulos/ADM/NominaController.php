<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Nomina;
use App\Models\Personal;
use App\Models\User;
use Illuminate\Http\Request;

class NominaController extends Controller
{
    public function index(Request $request)
    {
        $query = Nomina::with('empleado');

        if ($anio = $request->input('anio')) {
            $query->where('anio', $anio);
        }
        if ($mes = $request->input('mes')) {
            $query->where('mes', $mes);
        }
        if ($periodo = $request->input('tipo_periodo')) {
            $query->where('tipo_periodo', $periodo);
        }

        $registros = $query->orderByDesc('periodo_inicio')->paginate(20);

        return view('modulos.adm.nomina.index', compact('registros'));
    }

    public function create()
    {
        $empleados = User::where('status', 'active')->orderBy('name')->get();

        $personalData = Personal::whereIn('id_usuario', $empleados->pluck('id'))
            ->get()
            ->keyBy('id_usuario')
            ->map(fn($p) => [
                'area'   => $p->area,
                'puesto' => $p->puesto,
                'sueldo' => (float) $p->sueldo,
            ]);

        return view('modulos.adm.nomina.create', compact('empleados', 'personalData'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_periodo'    => 'required|in:primera_quincena,segunda_quincena',
            'periodo_inicio'  => 'required|date',
            'periodo_fin'     => 'required|date|after_or_equal:periodo_inicio',
            'empleado_id'     => 'required|exists:users,id',
            'codigo_empleado' => 'required|string|max:20',
            'departamento'    => 'required|string|max:100',
            'regimen'         => 'required|in:confianza,lista_raya',
            'sueldo_bruto'    => 'required|numeric|min:0',
            'compensacion'    => 'nullable|numeric|min:0',
            'total_deducciones'      => 'required|numeric|min:0',
            'impuesto_estatal_2pct'  => 'nullable|numeric|min:0',
            'isr'             => 'nullable|numeric|min:0',
            'retardos'        => 'nullable|integer|min:0',
            'faltas'          => 'nullable|integer|min:0',
        ]);

        $inicio = \Carbon\Carbon::parse($validated['periodo_inicio']);
        $anio = $inicio->year;
        $mes  = $inicio->month;
        $tipo = $validated['tipo_periodo'];

        $last = Nomina::where('folio_nomina', 'like', "NOM-{$anio}-{$mes}-%")
            ->orderByDesc('folio_nomina')->value('folio_nomina');
        $num   = $last ? ((int) substr($last, -3) + 1) : 1;
        $folio = sprintf('NOM-%d-%02d-%s-%03d', $anio, $mes, $tipo === 'primera_quincena' ? '1Q' : '2Q', $num);

        $exists = Nomina::where('empleado_id', $validated['empleado_id'])
            ->where('tipo_periodo', $tipo)
            ->where('anio', $anio)
            ->where('mes', $mes)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['empleado_id' => 'Ya existe una nómina para este empleado en el período seleccionado.'])
                ->withInput();
        }

        $compensacion     = (float) ($validated['compensacion'] ?? 0);
        $totalPercepciones = (float) $validated['sueldo_bruto'] + $compensacion;
        $isr              = (float) ($validated['isr'] ?? 0);
        $imp2pct          = (float) ($validated['impuesto_estatal_2pct'] ?? 0);
        $totalDeducciones = (float) $validated['total_deducciones'];
        $neto             = $totalPercepciones - $totalDeducciones;

        Nomina::create([
            'folio_nomina'         => $folio,
            'tipo_periodo'         => $tipo,
            'periodo_inicio'       => $validated['periodo_inicio'],
            'periodo_fin'          => $validated['periodo_fin'],
            'anio'                 => $anio,
            'mes'                  => $mes,
            'empleado_id'          => $validated['empleado_id'],
            'codigo_empleado'      => $validated['codigo_empleado'],
            'departamento'         => $validated['departamento'],
            'regimen'              => $validated['regimen'],
            'sueldo_bruto'         => $validated['sueldo_bruto'],
            'compensacion'         => $compensacion,
            'total_percepciones'   => $totalPercepciones,
            'total_deducciones'    => $totalDeducciones,
            'impuesto_estatal_2pct'=> $imp2pct,
            'isr'                  => $isr,
            'sueldo_neto'          => $neto,
            'retardos'             => $validated['retardos'] ?? 0,
            'faltas'               => $validated['faltas'] ?? 0,
            'estatus'              => 'borrador',
            'creado_por'           => $request->user()->id_usuario,
        ]);

        return redirect()->route('ADM.Nomina.index')
            ->with('success', "Nómina {$folio} capturada.");
    }

    public function show(Nomina $nomina)
    {
        $nomina->load('empleado', 'autorizadoPor', 'creadoPor');

        return view('modulos.adm.nomina.show', compact('nomina'));
    }

    public function validateHours(Request $request, Nomina $nomina)
    {
        if ($nomina->estatus !== 'borrador') {
            return back()->with('error', 'Las horas solo se pueden validar en estado borrador.');
        }

        $nomina->update([
            'horas_validadas' => true,
            'estatus'         => 'horas_validadas',
        ]);

        return back()->with('success', 'Horas validadas. Puede solicitar el subsidio estatal.');
    }

    public function requestSubsidy(Request $request, Nomina $nomina)
    {
        if (!$nomina->canRequestSubsidy()) {
            return back()->with('error', 'Valide las horas antes de solicitar el subsidio.');
        }

        $request->validate(['folio_solicitud_subsidio' => 'required|string|max:50']);

        $nomina->update([
            'folio_solicitud_subsidio' => $request->folio_solicitud_subsidio,
            'solicitado_en'            => now(),
            'estatus'                  => 'subsidio_solicitado',
        ]);

        return back()->with('success', 'Solicitud de subsidio registrada. Esperando respuesta de Tesorería estatal.');
    }

    public function confirmSubsidy(Request $request, Nomina $nomina)
    {
        $request->validate(['monto_subsidio' => 'required|numeric|min:0']);

        if ($nomina->estatus !== 'subsidio_solicitado') {
            return back()->with('error', 'El subsidio no ha sido solicitado.');
        }

        $nomina->update([
            'subsidio_recibido'    => true,
            'subsidio_recibido_en' => now(),
            'monto_subsidio'       => $request->monto_subsidio,
            'estatus'              => 'subsidio_recibido',
        ]);

        return back()->with('success', 'Subsidio confirmado. Puede autorizar el pago.');
    }

    public function authorizePayment(Request $request, Nomina $nomina)
    {
        if (!$nomina->canAuthorizePayment()) {
            return back()->with('error', 'El subsidio debe estar recibido antes de autorizar el pago.');
        }

        $nomina->update([
            'pago_autorizado' => true,
            'autorizado_por'  => $request->user()->id_usuario,
            'estatus'         => 'autorizado',
        ]);

        return back()->with('success', 'Pago autorizado por Dirección.');
    }

    public function sign(Request $request, Nomina $nomina)
    {
        if ($nomina->estatus !== 'pagado' && $nomina->estatus !== 'autorizado') {
            return back()->with('error', 'El pago debe estar autorizado antes de firmar.');
        }

        $nomina->update([
            'empleado_firmo' => true,
            'firmado_en'     => now(),
            'estatus'        => 'firmado',
        ]);

        return back()->with('success', 'Nómina firmada por el empleado.');
    }

    public function destroy(Nomina $nomina)
    {
        if ($nomina->estatus !== 'borrador') {
            return back()->with('error', 'Solo se pueden eliminar nóminas en estado borrador.');
        }

        $nomina->delete();

        return redirect()->route('ADM.Nomina.index')
            ->with('success', 'Registro de nómina eliminado.');
    }
}
