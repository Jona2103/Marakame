<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::unprepared("
            DROP TRIGGER IF EXISTS trg_inventario_medico_stock_update;
            CREATE TRIGGER trg_inventario_medico_stock_update
            AFTER INSERT ON movimientos_inventario_medico
            FOR EACH ROW
            BEGIN
                IF NEW.tipo_movimiento = 'entrada' THEN
                    UPDATE inventario_medico SET stock_actual = stock_actual + NEW.cantidad WHERE id = NEW.inventario_medico_id;
                ELSEIF NEW.tipo_movimiento = 'salida' THEN
                    UPDATE inventario_medico SET stock_actual = stock_actual - NEW.cantidad WHERE id = NEW.inventario_medico_id;
                ELSEIF NEW.tipo_movimiento = 'ajuste' THEN
                    UPDATE inventario_medico SET stock_actual = NEW.cantidad WHERE id = NEW.inventario_medico_id;
                END IF;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS trg_inventario_medico_stock_update;");
    }
};
