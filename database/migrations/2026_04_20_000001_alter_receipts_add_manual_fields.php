<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('receipts', function (Blueprint $table) {
            // Datos del pagador (formato oficial Marakame)
            $table->string('nombre_pagador')->nullable()->after('notes');
            $table->string('direccion_pagador')->nullable()->after('nombre_pagador');
            $table->string('cp_pagador', 5)->nullable()->after('direccion_pagador');
            $table->string('rfc_pagador', 13)->nullable()->after('cp_pagador');
            $table->string('telefono_pagador', 15)->nullable()->after('rfc_pagador');
            // Datos del paciente
            $table->string('clave_paciente')->nullable()->after('telefono_pagador');
            // Desglose de concepto (tratamiento + programa familiar)
            $table->decimal('monto_tratamiento', 12, 2)->default(0)->after('clave_paciente');
            $table->decimal('monto_programa_familiar', 12, 2)->default(0)->after('monto_tratamiento');
            $table->enum('tipo_pago', ['tratamiento', 'programa_familiar', 'ambos'])->default('tratamiento')->after('monto_programa_familiar');
            $table->string('importe_con_letra')->nullable()->after('tipo_pago');
            // Firmas (confirmación digital)
            $table->boolean('firma_pagador')->default(false)->after('importe_con_letra');
            $table->boolean('firma_receptor')->default(false)->after('firma_pagador');
            // Verificación por Recursos Financieros
            $table->foreignId('verificado_por')->nullable()->constrained('users')->nullOnDelete()->after('firma_receptor');
            $table->datetime('verificado_en')->nullable()->after('verificado_por');
            // Depósito bancario
            $table->date('fecha_deposito_banco')->nullable()->after('verificado_en');
            $table->string('referencia_deposito_banco')->nullable()->after('fecha_deposito_banco');
        });
    }

    public function down(): void
    {
        Schema::table('receipts', function (Blueprint $table) {
            $table->dropForeign(['verificado_por']);
            $table->dropColumn([
                'nombre_pagador', 'direccion_pagador', 'cp_pagador', 'rfc_pagador',
                'telefono_pagador', 'clave_paciente', 'monto_tratamiento',
                'monto_programa_familiar', 'tipo_pago', 'importe_con_letra',
                'firma_pagador', 'firma_receptor', 'verificado_por', 'verificado_en',
                'fecha_deposito_banco', 'referencia_deposito_banco',
            ]);
        });
    }
};
