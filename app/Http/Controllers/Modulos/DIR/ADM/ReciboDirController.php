<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\Receipt;
use Illuminate\Http\Request;

class ReciboDirController extends Controller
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
        return view('modulos.dir.adm.recibos.index', compact('receipts', 'totals'));
    }

    public function show(Receipt $recibo)
    {
        $recibo->load('patient', 'createdBy');
        return view('modulos.dir.adm.recibos.show', compact('recibo'));
    }
}
