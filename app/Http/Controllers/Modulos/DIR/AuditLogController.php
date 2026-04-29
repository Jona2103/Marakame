<?php

namespace App\Http\Controllers\Modulos\DIR;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Muestra el registro de auditoría del sistema.
     */
    public function index(Request $request): View
    {
        $query = AuditLog::with('user');

        // Optional filtering
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Sorting and Pagination
        $logs = $query->latest('created_at')->paginate(25)->withQueryString();

        return view('modulos.dir.logs.index', compact('logs'));
    }
}
