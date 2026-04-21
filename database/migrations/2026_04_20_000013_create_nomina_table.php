<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nomina', function (Blueprint $table) {
            $table->id();
            $table->string('folio_nomina', 20)->unique();
            $table->enum('tipo_periodo', ['primera_quincena', 'segunda_quincena']);
            $table->date('periodo_inicio');
            $table->date('periodo_fin');
            $table->smallInteger('anio');
            $table->tinyInteger('mes');
            // Empleado
            $table->foreignId('empleado_id')->constrained('users')->restrictOnDelete();
            $table->string('codigo_empleado');
            $table->string('departamento');
            $table->string('regimen')->default('confianza'); // confianza, lista_raya
            // Percepciones
            $table->decimal('sueldo_bruto', 12, 2);
            $table->decimal('compensacion', 12, 2)->default(0);
            $table->decimal('total_percepciones', 12, 2);
            // Deducciones
            $table->decimal('total_deducciones', 12, 2);
            $table->decimal('impuesto_estatal_2pct', 10, 2)->default(0);
            $table->decimal('isr', 10, 2)->default(0);
            $table->decimal('sueldo_neto', 12, 2);
            // Incidencias (captura desde reloj checador)
            $table->boolean('horas_validadas')->default(false);
            $table->integer('retardos')->default(0);
            $table->integer('faltas')->default(0);
            // Subsidio al salario (Tesorería estatal)
            $table->string('folio_solicitud_subsidio')->nullable();
            $table->datetime('solicitado_en')->nullable();
            $table->boolean('subsidio_recibido')->default(false);
            $table->datetime('subsidio_recibido_en')->nullable();
            $table->decimal('monto_subsidio', 12, 2)->default(0);
            // Autorización y firma
            $table->boolean('pago_autorizado')->default(false);
            $table->foreignId('autorizado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('empleado_firmo')->default(false);
            $table->datetime('firmado_en')->nullable();
            $table->enum('estatus', [
                'borrador', 'horas_validadas', 'subsidio_solicitado',
                'subsidio_recibido', 'autorizado', 'pagado', 'firmado',
            ])->default('borrador');
            $table->foreignId('creado_por')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['anio', 'mes', 'tipo_periodo']);
            $table->index('estatus');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nomina');
    }
};
