<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Marca;
use App\Models\Telefono;

class TelefonoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $marcas = Marca::pluck('id', 'nombre');

        $telefonos = [
            [
                'modelo'         => 'iPhone 17 Pro',
                'marca'          => 'Apple',
                'almacenamiento' => 256,
                'color'          => 'Naranja cósmico',
                'precio'         => 1319.00,
                'descuento'      => 0,
                'stock'          => 6,
                'lanzamiento'    => '2025-09-19',
                'destacado'      => true,
            ],
            [
                'modelo'         => 'iPhone 16e',
                'marca'          => 'Apple',
                'almacenamiento' => 128,
                'color'          => 'Negro',
                'precio'         => 719.00,
                'descuento'      => 15,
                'stock'          => 0,
                'lanzamiento'    => '2025-02-28',
                'destacado'      => false,
            ],
            [
                'modelo'         => 'Galaxy S25 Ultra',
                'marca'          => 'Samsung',
                'almacenamiento' => 512,
                'color'          => 'Titanio gris',
                'precio'         => 1459.99,
                'descuento'      => 20,
                'stock'          => 4,
                'lanzamiento'    => '2025-02-07',
                'destacado'      => true,
            ],
            [
                'modelo'         => 'Galaxy A56 5G',
                'marca'          => 'Samsung',
                'almacenamiento' => 256,
                'color'          => 'Gris oscuro',
                'precio'         => 499.00,
                'descuento'      => 10,
                'stock'          => 0,
                'lanzamiento'    => '2025-03-14',
                'destacado'      => true,
            ],
            [
                'modelo'         => 'Pixel 10 Pro',
                'marca'          => 'Google',
                'almacenamiento' => 256,
                'color'          => 'Obsidiana',
                'precio'         => 1099.00,
                'descuento'      => 0,
                'stock'          => 12,
                'lanzamiento'    => '2025-08-28',
                'destacado'      => true,
            ],
            [
                'modelo'         => 'Pixel 9a',
                'marca'          => 'Google',
                'almacenamiento' => 128,
                'color'          => 'Porcelana',
                'precio'         => 549.99,
                'descuento'      => 25,
                'stock'          => 7,
                'lanzamiento'    => '2025-04-10',
                'destacado'      => false,
            ],
            [
                'modelo'         => 'Xiaomi 15T Pro',
                'marca'          => 'Xiaomi',
                'almacenamiento' => 512,
                'color'          => 'Negro',
                'precio'         => 799.00,
                'descuento'      => 0,
                'stock'          => 2,
                'lanzamiento'    => '2025-09-24',
                'destacado'      => false,
            ],
            [
                'modelo'         => 'Redmi 15C',
                'marca'          => 'Xiaomi',
                'almacenamiento' => 128,
                'color'          => 'Verde menta',
                'precio'         => 149.99,
                'descuento'      => 0,
                'stock'          => 20,
                'lanzamiento'    => '2025-08-20',
                'destacado'      => false,
            ],
        ];

        foreach ($telefonos as $datos) {
            Telefono::create([
                'marca_id'       => $marcas[$datos['marca']],
                'modelo'         => $datos['modelo'],
                'almacenamiento' => $datos['almacenamiento'],
                'color'          => $datos['color'],
                'precio'         => $datos['precio'],
                'descuento'      => $datos['descuento'],
                'stock'          => $datos['stock'],
                'lanzamiento'    => $datos['lanzamiento'],
                'destacado'      => $datos['destacado'],
            ]);
        }
        Telefono::factory(12)->create();
    }
}
