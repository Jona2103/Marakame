<?php

namespace App\Console\Commands;

use App\Models\ArticuloOrdenCompra;
use App\Models\ArticuloRecepcion;
use App\Models\Inventario;
use App\Models\MovimientoInventario;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class LimpiarNombresInventario extends Command
{
    protected $signature = 'inventario:limpiar-nombres {--dry-run : Mostrar los cambios sin aplicarlos}';

    protected $description = 'Repara registros de Inventario cuyo nombre == descripcion (legacy del autoalta de Recepción)';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');

        $this->info($dryRun ? '── Modo DRY-RUN (sin escribir) ──' : '── Aplicando cambios ──');

        $candidatos = Inventario::whereColumn('nombre', 'descripcion')
            ->orderBy('id')
            ->get();

        if ($candidatos->isEmpty()) {
            $this->info('No se encontraron inventarios con nombre == descripcion.');
            return self::SUCCESS;
        }

        $this->info("Encontrados {$candidatos->count()} candidatos a corregir.");
        $this->newLine();

        $reparados = 0;
        $sinFuente = 0;

        foreach ($candidatos as $inv) {
            $nombreReal = $this->resolverNombre($inv);

            if (!$nombreReal || $nombreReal === $inv->nombre) {
                $sinFuente++;
                $this->line("  · [#{$inv->id}] {$inv->nombre} — sin fuente; se omite");
                continue;
            }

            $this->line("  ✓ [#{$inv->id}] '{$inv->nombre}' → '{$nombreReal}'");

            if (!$dryRun) {
                DB::transaction(function () use ($inv, $nombreReal) {
                    $nuevoSku = 'SKU-' . strtoupper(substr(md5($nombreReal), 0, 8));
                    $skuFinal = Inventario::where('sku', $nuevoSku)
                        ->where('id', '!=', $inv->id)
                        ->exists()
                        ? $inv->sku
                        : $nuevoSku;

                    $inv->update([
                        'nombre' => $nombreReal,
                        'sku'    => $skuFinal,
                    ]);
                });
            }

            $reparados++;
        }

        $this->newLine();
        $this->info("Reparados: {$reparados}");
        $this->info("Sin fuente confiable: {$sinFuente}");

        if ($dryRun) {
            $this->warn('Ningún cambio fue persistido. Ejecuta sin --dry-run para aplicar.');
        }

        return self::SUCCESS;
    }

    private function resolverNombre(Inventario $inv): ?string
    {
        $artRecepcion = ArticuloRecepcion::where('inventario_id', $inv->id)
            ->whereNotNull('nombre')
            ->where('nombre', '!=', '')
            ->whereColumn('nombre', '!=', 'descripcion')
            ->orderBy('id')
            ->first();

        if ($artRecepcion?->nombre) {
            return $artRecepcion->nombre;
        }

        $artRecepcionConOC = ArticuloRecepcion::where('inventario_id', $inv->id)
            ->whereNotNull('articulo_orden_compra_id')
            ->orderBy('id')
            ->first();

        if ($artRecepcionConOC) {
            $artOC = ArticuloOrdenCompra::find($artRecepcionConOC->articulo_orden_compra_id);
            if ($artOC?->nombre && $artOC->nombre !== $artOC->descripcion) {
                return $artOC->nombre;
            }
        }

        $movimientos = MovimientoInventario::where('inventario_id', $inv->id)
            ->where('tipo_referencia', 'RecepcionAlmacen')
            ->pluck('referencia_id');

        if ($movimientos->isNotEmpty()) {
            $artOC = ArticuloOrdenCompra::whereHas('ordenCompra.recepcionesAlmacen', function ($q) use ($movimientos) {
                $q->whereIn('id', $movimientos);
            })
                ->whereNotNull('nombre')
                ->where('nombre', '!=', '')
                ->whereColumn('nombre', '!=', 'descripcion')
                ->first();

            if ($artOC?->nombre) {
                return $artOC->nombre;
            }
        }

        return null;
    }
}
