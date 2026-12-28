<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoBaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('Cargos')->insertOrIgnore([
            ['id_ca' => 1, 'nombre' => 'Administrador'],
            ['id_ca' => 2, 'nombre' => 'Cajero'],
            ['id_ca' => 3, 'nombre' => 'Repartidor'],
        ]);

        DB::table('MetodosPago')->insertOrIgnore([
            ['id_metpago' => 1, 'metodo' => 'Efectivo'],
            ['id_metpago' => 2, 'metodo' => 'Tarjeta'],
            ['id_metpago' => 3, 'metodo' => 'Transferencia'],
        ]);
    }
}
