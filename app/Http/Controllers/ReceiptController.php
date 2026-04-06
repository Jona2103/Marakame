<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Receipt;
use Illuminate\Http\Request;

class ReceiptController extends Controller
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

        // Totales para dashboard financiero
        $totals = [
            'pending' => Receipt::pending()->sum('amount'),
            'paid'    => Receipt::paid()->sum('amount'),
        ];

        return view('finance.receipts.index', compact('receipts', 'totals'));
    }

    public function create(Request $request)
    {
        $patients = Patient::whereIn('status', ['active', 'discharged', 'follow_up'])
            ->orderBy('last_name')
            ->get();

        return view('finance.receipts.create', compact('patients'));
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

        // Generar folio: REC-{YEAR}-{####}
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
            ->route('receipts.show', $receipt)
            ->with('success', "Recibo {$receipt->receipt_folio} creado.");
    }

    public function show(Receipt $receipt)
    {
        $receipt->load('patient', 'admission', 'createdBy');

        return view('finance.receipts.show', compact('receipt'));
    }

    public function edit(Receipt $receipt)
    {
        return view('finance.receipts.edit', compact('receipt'));
    }

    public function update(Request $request, Receipt $receipt)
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

        $receipt->update($validated);

        return redirect()
            ->route('receipts.show', $receipt)
            ->with('success', 'Recibo actualizado.');
    }

    public function destroy(Receipt $receipt)
    {
        $receipt->delete();

        return redirect()
            ->route('receipts.index')
            ->with('success', 'Recibo eliminado.');
    }
}
