<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('receipts', function (Blueprint $table) {
            if (!Schema::hasColumn('receipts', 'nombre_pagador'))
                $table->string('nombre_pagador')->nullable()->after('notes');
            if (!Schema::hasColumn('receipts', 'direccion_pagador'))
                $table->string('direccion_pagador')->nullable()->after('nombre_pagador');
            if (!Schema::hasColumn('receipts', 'cp_pagador'))
                $table->string('cp_pagador', 5)->nullable()->after('direccion_pagador');
            if (!Schema::hasColumn('receipts', 'rfc_pagador'))
                $table->string('rfc_pagador', 13)->nullable()->after('cp_pagador');
            if (!Schema::hasColumn('receipts', 'telefono_pagador'))
                $table->string('telefono_pagador', 15)->nullable()->after('rfc_pagador');
            if (!Schema::hasColumn('receipts', 'clave_paciente'))
                $table->string('clave_paciente')->nullable()->after('telefono_pagador');
            if (!Schema::hasColumn('receipts', 'monto_tratamiento'))
                $table->decimal('monto_tratamiento', 12, 2)->default(0)->after('clave_paciente');
            if (!Schema::hasColumn('receipts', 'monto_programa_familiar'))
                $table->decimal('monto_programa_familiar', 12, 2)->default(0)->after('monto_tratamiento');
            if (!Schema::hasColumn('receipts', 'tipo_pago'))
                $table->enum('tipo_pago', ['tratamiento', 'programa_familiar', 'ambos'])->default('tratamiento')->after('monto_programa_familiar');
            if (!Schema::hasColumn('receipts', 'importe_con_letra'))
                $table->string('importe_con_letra')->nullable()->after('tipo_pago');
            if (!Schema::hasColumn('receipts', 'firma_pagador'))
                $table->boolean('firma_pagador')->default(false)->after('importe_con_letra');
            if (!Schema::hasColumn('receipts', 'firma_receptor'))
                $table->boolean('firma_receptor')->default(false)->after('firma_pagador');
            if (!Schema::hasColumn('receipts', 'verificado_por'))
                $table->foreignId('verificado_por')->nullable()->constrained('users')->nullOnDelete()->after('firma_receptor');
            if (!Schema::hasColumn('receipts', 'verificado_en'))
                $table->datetime('verificado_en')->nullable()->after('verificado_por');
            if (!Schema::hasColumn('receipts', 'fecha_deposito_banco'))
                $table->date('fecha_deposito_banco')->nullable()->after('verificado_en');
            if (!Schema::hasColumn('receipts', 'referencia_deposito_banco'))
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
