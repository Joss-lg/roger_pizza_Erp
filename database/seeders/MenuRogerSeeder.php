<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuRogerSeeder extends Seeder
{
    public function run(): void
    {
        // =========================================================
        // 1) CATEGORÍAS
        // =========================================================
        DB::table('CategoriasProd')->insertOrIgnore([
            ['id_cat' => 1, 'descripcion' => 'Pizzas Redondas'],
            ['id_cat' => 2, 'descripcion' => 'Pizza Barra'],
            ['id_cat' => 3, 'descripcion' => 'Pizza Rectangular'],
            ['id_cat' => 4, 'descripcion' => 'Pizza Cuadrada'],
            ['id_cat' => 5, 'descripcion' => 'Refrescos'],
            ['id_cat' => 6, 'descripcion' => 'Paquetes'],
        ]);

        // =========================================================
        // 2) TAMAÑOS DE PIZZA (precios para redondas 2x1)
        // =========================================================
        DB::table('TamanosPizza')->insert([
            ['id_tamano_pizza' => 1, 'tamano' => 'Chica',    'precio' => 180],
            ['id_tamano_pizza' => 2, 'tamano' => 'Mediana',  'precio' => 265],
            ['id_tamano_pizza' => 3, 'tamano' => 'Grande',   'precio' => 335],
            ['id_tamano_pizza' => 4, 'tamano' => 'Familiar', 'precio' => 395],
        ]);

        // =========================================================
        // 3) TAMAÑOS DE REFRESCOS
        // =========================================================
        DB::table('TamanosRefrescos')->insert([
            ['id_tamano' => 1, 'tamano' => '2 L',   'precio' => 55],
            ['id_tamano' => 2, 'tamano' => '2.5 L', 'precio' => 70],
            ['id_tamano' => 3, 'tamano' => '600 ml','precio' => 25],
        ]);

        // =========================================================
        // 4) ESPECIALIDADES (16 pizzas de la carta)
        // =========================================================
        $especialidades = [
            ['nombre' => 'Roger Especial',       'descripcion' => 'Champiñón, peperoni, chorizo, salami, cebolla, pimiento verde y jamón'],
            ['nombre' => 'Hawaiana Tradicional', 'descripcion' => 'Jamón, piña y tocino'],
            ['nombre' => 'Hawaiana Especial',    'descripcion' => 'Jamón, piña, cereza y durazno'],
            ['nombre' => 'Ranchera',             'descripcion' => 'Frijoles, rajas y chorizo'],
            ['nombre' => 'Mexicana',             'descripcion' => 'Pierna, pollo, jalapeños y aguacate'],
            ['nombre' => 'Cubana',               'descripcion' => 'Pierna, atún, jalapeños, jitomate, tocino y aguacate'],
            ['nombre' => 'Vegetariana',          'descripcion' => 'Champiñones, cebolla, pimiento verde y aceitunas'],
            ['nombre' => 'Mafiosa',              'descripcion' => 'Champiñón, salami, atún y aguacate'],
            ['nombre' => 'Combinada',            'descripcion' => 'Champiñón, chorizo, salami, cebolla, pimiento verde y jamón'],
            ['nombre' => 'Carnes Frías',         'descripcion' => 'Pierna, salchicha, salami, jamón y peperoni'],
            ['nombre' => 'Al Pastor Normal',     'descripcion' => 'Jamón, piña y chorizo'],
            ['nombre' => 'Al Pastor Especial',   'descripcion' => 'Carne al pastor, piña, chipotle y cebolla'],
            ['nombre' => 'Clásica',              'descripcion' => 'Champiñones, peperoni y pimiento verde'],
            ['nombre' => 'Atún Especial',        'descripcion' => 'Atún, champiñones y aguacate'],
            ['nombre' => 'Chipotluda',           'descripcion' => 'Pollo, cebolla, chipotle y ajonjolí'],
            ['nombre' => 'Campestre',            'descripcion' => 'Elote, cebolla, jalapeños y pollo'],
        ];
        DB::table('Especialidades')->insert($especialidades);

        // =========================================================
        // 5) PIZZAS REDONDAS (16 especialidades × 4 tamaños = 64)
        // =========================================================
        $pizzas = [];
        $totalEsp = count($especialidades);
        for ($esp = 1; $esp <= $totalEsp; $esp++) {
            for ($tam = 1; $tam <= 4; $tam++) {
                $pizzas[] = [
                    'id_esp'          => $esp,
                    'id_tamano_pizza' => $tam,
                    'id_cat'          => 1, // Pizzas Redondas
                ];
            }
        }
        DB::table('Pizzas')->insert($pizzas);

        // =========================================================
        // 6) PIZZA BARRA  — $290 (una por especialidad)
        // =========================================================
        $barra = [];
        for ($esp = 1; $esp <= $totalEsp; $esp++) {
            $barra[] = [
                'id_especialidad' => $esp,
                'id_cat'          => 2,
                'precio'          => 290,
            ];
        }
        DB::table('Barra')->insert($barra);

        // =========================================================
        // 7) PIZZA RECTANGULAR — $395 (una por especialidad)
        // =========================================================
        $rect = [];
        for ($esp = 1; $esp <= $totalEsp; $esp++) {
            $rect[] = [
                'id_esp' => $esp,
                'id_cat' => 3,
                'precio' => 395,
            ];
        }
        DB::table('Rectangular')->insert($rect);

        // =========================================================
        // 8) PIZZA CUADRADA — $315 (usa tabla Barra con cat=4)
        //    El volante incluye 4 formatos, pero el sistema actual
        //    sólo tiene Barra y Rectangular como "formatos planos".
        //    Metemos Cuadrada en Barra con categoría 4 para
        //    diferenciarla por precio/cat al vender.
        // =========================================================
        $cuadrada = [];
        for ($esp = 1; $esp <= $totalEsp; $esp++) {
            $cuadrada[] = [
                'id_especialidad' => $esp,
                'id_cat'          => 4,
                'precio'          => 315,
            ];
        }
        DB::table('Barra')->insert($cuadrada);

        // =========================================================
        // 9) REFRESCOS
        // =========================================================
        DB::table('Refrescos')->insert([
            ['nombre' => 'Coca Cola',     'id_tamano' => 1, 'id_cat' => 5],
            ['nombre' => 'Coca Cola',     'id_tamano' => 2, 'id_cat' => 5],
            ['nombre' => 'Coca Cola',     'id_tamano' => 3, 'id_cat' => 5],
            ['nombre' => 'Fanta Naranja', 'id_tamano' => 1, 'id_cat' => 5],
            ['nombre' => 'Fanta Naranja', 'id_tamano' => 2, 'id_cat' => 5],
            ['nombre' => 'Fresca',        'id_tamano' => 1, 'id_cat' => 5],
            ['nombre' => 'Fresca',        'id_tamano' => 2, 'id_cat' => 5],
            ['nombre' => 'Sprite',        'id_tamano' => 1, 'id_cat' => 5],
            ['nombre' => 'Sprite',        'id_tamano' => 2, 'id_cat' => 5],
            ['nombre' => 'Agua Mineral',  'id_tamano' => 3, 'id_cat' => 5],
        ]);

        // =========================================================
        // 10) PAQUETES (combos del volante)
        // =========================================================
        DB::table('Paquetes')->insert([
            ['nombre' => 'PROMO 1',  'descripcion' => 'Pizza Barra + Refresco 2 L',       'precio' => 290],
            ['nombre' => 'PROMO 2',  'descripcion' => 'Pizza Cuadrada + Refresco 2 L',    'precio' => 315],
            ['nombre' => 'PROMO 3',  'descripcion' => 'Pizza Rectangular + Refresco 2.5 L','precio' => 395],
            ['nombre' => 'SUPER',    'descripcion' => 'Pizza Grande: 1 Hawaiana + 1 Peperoni', 'precio' => 320],
        ]);

        // =========================================================
        // 11) INGREDIENTES (para mitad y mitad / extras)
        // =========================================================
        $ingredientes = [
            'Champiñón', 'Peperoni', 'Chorizo', 'Salami', 'Cebolla',
            'Pimiento Verde', 'Jamón', 'Piña', 'Tocino', 'Cereza',
            'Durazno', 'Frijoles', 'Rajas', 'Pierna', 'Pollo',
            'Jalapeños', 'Aguacate', 'Atún', 'Jitomate', 'Aceitunas',
            'Salchicha', 'Al Pastor', 'Chipotle', 'Ajonjolí', 'Elote',
        ];
        DB::table('Ingredientes')->insert(
            array_map(fn($i) => ['ingrediente' => $i], $ingredientes)
        );

        $this->command->info('Menú Roger cargado: 16 especialidades × 4 tamaños + Barra/Cuadrada/Rectangular + 4 paquetes.');
    }
}
