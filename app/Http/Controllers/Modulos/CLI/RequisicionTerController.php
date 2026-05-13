<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class RequisicionTerController extends Controller
{
    public function index(): View
    {
        return view('modulos.cli.ter.requisiciones.index');
    }

    public function create(): View
    {
        return view('modulos.cli.ter.requisiciones.create');
    }

    public function store()
    {
        return redirect()->route('CLI.TerRequisiciones.index');
    }

    public function show(string $requisicion): View
    {
        return view('modulos.cli.ter.requisiciones.show');
    }
}
