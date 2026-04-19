<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Receipt;
use Illuminate\Http\Request;

class ReciboController extends Controller
{
    public function index(Request $request)
    {
        $query = Receipt::with('patient', 'createdBy');

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $receipts = $query->orderByDesc('created_at')->paginate(15);

        $totals = [
            'pending' => Receipt::pending()->sum('amount'),
            'paid'    => Receipt::paid()->sum('amount'),
        ];

        return view('modulos.adm.recibos.index', compact('receipts', 'totals'));
    }

    public function create(Request $request)
    {
        $patients = Patient::whereIn('status', ['active', 'discharged', 'follow_up'])
            ->orderBy('last_name')
            ->get();

        return view('modulos.adm.recibos.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'admission_id'     => 'nullable|exists:admissions,id',
            'amount'           => 'required|numeric|min:0.01',
            'concept'          => 'required|string|max:255',
            'payment_method'   => 'required|in:cash,card,transfer,check',
            'reference_number' => 'nullable|string|max:255',
            'status'           => 'required|in:pending,paid',
            'payment_date'     => 'nullable|date',
            'notes'            => 'nullable|string',
        ]);

        $user = $request->user();
        $validated['created_by']  = $user->id;
        $validated['author_role'] = $user->role;

        $year = now()->year;
        $lastFolio = Receipt::where('receipt_folio', 'like', "REC-{$year}-%")
            ->orderByDesc('receipt_folio')
            ->value('receipt_folio');

        $nextNum = 1;
        if ($lastFolio) {
            $nextNum = (int) substr($lastFolio, -4) + 1;
        }
        $validated['receipt_folio'] = sprintf('REC-%d-%04d', $year, $nextNum);

        if ($validated['status'] === 'paid' && !$validated['payment_date']) {
            $validated['payment_date'] = now();
        }

        $receipt = Receipt::create($validated);

        return redirect()
            ->route('ADM.Recibos.show', $receipt)
            ->with('success', "Recibo {$receipt->receipt_folio} creado.");
    }

    public function show(Receipt $recibo)
    {
        $recibo->load('patient', 'admission', 'createdBy');

        return view('modulos.adm.recibos.show', ['receipt' => $recibo]);
    }

    public function edit(Receipt $recibo)
    {
        return view('modulos.adm.recibos.edit', ['receipt' => $recibo]);
    }

    public function update(Request $request, Receipt $recibo)
    {
        $validated = $request->validate([
            'amount'           => 'required|numeric|min:0.01',
            'concept'          => 'required|string|max:255',
            'payment_method'   => 'required|in:cash,card,transfer,check',
            'reference_number' => 'nullable|string|max:255',
            'status'           => 'required|in:pending,paid,cancelled,refunded',
            'payment_date'     => 'nullable|date',
            'notes'            => 'nullable|string',
        ]);

        if ($validated['status'] === 'paid' && !$validated['payment_date']) {
            $validated['payment_date'] = now();
        }

        $recibo->update($validated);

        return redirect()
            ->route('ADM.Recibos.show', $recibo)
            ->with('success', 'Recibo actualizado.');
    }

    public function destroy(Receipt $recibo)
    {
        $recibo->delete();

        return redirect()
            ->route('ADM.Recibos.index')
            ->with('success', 'Recibo eliminado.');
    }
}
