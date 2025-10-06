<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bicicleta;

class BicicletaSeeder extends Seeder
{
    public function run()
    {
        $bicicletas = [
            [
                'nombre' => 'Slash 9.9 AXS',
                'marca' => 'Trek',
                'tipo' => 'Enduro',
                'precio' => 269,999.00,
                'color' => 'Verde olivo',
                'velocidades' => 12,
                'descripcion' => 'Bicicleta de montaña profesional con suspensión completa, ideal para terrenos difíciles.',
                'imagen' => 'https://media.trekbikes.com/image/upload/w_1920,h_1440,c_pad,f_auto,fl_progressive:semi,q_auto/Slash99XXAXS-25-47281-A-Portrait',
                'disponible' => true
            ],
            [
                'nombre' => 'Speedster Road 2000',
                'marca' => 'Giant',
                'tipo' => 'Ruta',
                'precio' => 22500.00,
                'color' => 'Rojo',
                'velocidades' => 18,
                'descripcion' => 'Bicicleta de ruta ligera y aerodinámica, perfecta para largas distancias.',
                'imagen' => 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=400',
                'disponible' => true
            ],
            [
                'nombre' => 'City Comfort',
                'marca' => 'Specialized',
                'tipo' => 'Urbana',
                'precio' => 8500.00,
                'color' => 'Azul',
                'velocidades' => 7,
                'descripcion' => 'Bicicleta urbana cómoda para el día a día en la ciudad.',
                'imagen' => 'https://images.unsplash.com/photo-1511994298241-608e28f14fde?w=400',
                'disponible' => true
            ],
            [
                'nombre' => 'Trail Blazer 500',
                'marca' => 'Cannondale',
                'tipo' => 'Montaña',
                'precio' => 18750.00,
                'color' => 'Verde',
                'velocidades' => 24,
                'descripcion' => 'Bicicleta de montaña con tecnología avanzada de amortiguación.',
                'imagen' => 'https://images.unsplash.com/photo-1532298229144-0ec0c57515c7?w=400',
                'disponible' => true
            ],
            [
                'nombre' => 'Urban Explorer',
                'marca' => 'Bianchi',
                'tipo' => 'Urbana',
                'precio' => 9999.99,
                'color' => 'Blanco',
                'velocidades' => 8,
                'descripcion' => 'Perfecta para explorar la ciudad con estilo y comodidad.',
                'imagen' => 'https://images.unsplash.com/photo-1571333250630-f0230c320b6d?w=400',
                'disponible' => true
            ],
            [
                'nombre' => 'Racing Pro Elite',
                'marca' => 'Scott',
                'tipo' => 'Ruta',
                'precio' => 28999.00,
                'color' => 'Amarillo',
                'velocidades' => 22,
                'descripcion' => 'Bicicleta de competición profesional con marco de carbono.',
                'imagen' => 'https://images.unsplash.com/photo-1505705694340-019e1e335916?w=400',
                'disponible' => false
            ],
            [
                'nombre' => 'Kids Adventure',
                'marca' => 'Trek',
                'tipo' => 'Infantil',
                'precio' => 4500.00,
                'color' => 'Rosa',
                'velocidades' => 1,
                'descripcion' => 'Bicicleta segura y resistente para los más pequeños.',
                'imagen' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400',
                'disponible' => true
            ],
            [
                'nombre' => 'Electric City E-Bike',
                'marca' => 'Giant',
                'tipo' => 'Eléctrica',
                'precio' => 35000.00,
                'color' => 'Gris',
                'velocidades' => 10,
                'descripcion' => 'Bicicleta eléctrica con autonomía de 80km, ideal para desplazamientos urbanos.',
                'imagen' => 'https://images.unsplash.com/photo-1559348349-86f1f65817fe?w=400',
                'disponible' => true
            ]
        ];

        foreach ($bicicletas as $bicicleta) {
            Bicicleta::create($bicicleta);
        }
    }
}
