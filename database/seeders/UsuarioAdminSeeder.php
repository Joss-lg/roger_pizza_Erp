<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioAdminSeeder extends Seeder
{
    public function run(): void
    {
        $sucursal = DB::table('Sucursal')->first();
        $id_suc = $sucursal
            ? $sucursal->id_suc
            : DB::table('Sucursal')->insertGetId([
                'nombre'    => 'Principal',
                'direccion' => 'Dirección por definir',
                'telefono'  => '',
            ]);

        if (!DB::table('Empleados')->where('nickName', 'admin')->exists()) {
            DB::table('Empleados')->insert([
                'nombre'    => 'Administrador',
                'direccion' => '',
                'telefono'  => '',
                'id_ca'     => 1,
                'id_suc'    => $id_suc,
                'nickName'  => 'admin',
                'password'  => Hash::make('admin123'),
                'status'    => 1,
            ]);
        }

        $this->command->info('Administrador creado: usuario "admin" / password "admin123"');
    }
}
