<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

trait RegistraEtapaAspirante
{
    protected function insertarEtapaBitacora(
        string $idAspirante,
        int $etapaAnterior,
        int $etapaNueva,
        bool $redireccionado = false,
        ?string $notas = null
    ): void {
        DB::table('etapa_bitacora')->insert([
            'id_aspirante'   => $idAspirante,
            'etapa_anterior' => $etapaAnterior,
            'etapa_nueva'    => $etapaNueva,
            'redireccionado' => $redireccionado,
            'notas'          => $notas,
            'id_user'        => Auth::id(),
            'created_at'     => now(),
        ]);
    }

    protected function avanzarEtapaAspirante(object $aspirante, int $nuevaEtapa, ?string $notas = null): void
    {
        DB::table('aspirante')
            ->where('id_aspirante', $aspirante->id_aspirante)
            ->update([
                'etapa'                => $nuevaEtapa,
                'etapa_actualizado_en' => now(),
                'etapa_actualizado_por' => Auth::id(),
                'updated_at'           => now(),
            ]);

        $this->insertarEtapaBitacora($aspirante->id_aspirante, $aspirante->etapa, $nuevaEtapa, false, $notas);
    }
}
