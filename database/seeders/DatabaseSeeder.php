<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subasta;
use App\Models\Oferta;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear subastas de ejemplo
        $subastas = [
            [
                'nombre_vendedor' => 'Juan García',
                'descripcion' => 'Laptop Dell XPS 13 en excelente estado, pantalla 4K, i7, 16GB RAM, SSD 512GB. Incluye funda y cargador original.',
                'precio_inicial' => 500.00,
                'fecha_realizacion' => now()->addDays(7),
            ],
            [
                'nombre_vendedor' => 'María López',
                'descripcion' => 'iPhone 14 Pro Max 256GB color Space Black, batería al 100%, nunca reparado. Incluye caja original y accesorios.',
                'precio_inicial' => 1000.00,
                'fecha_realizacion' => now()->addDays(5),
            ],
            [
                'nombre_vendedor' => 'Carlos Rodríguez',
                'descripcion' => 'PlayStation 5 con 2 controles DualSense, 5 juegos incluidos y suscripción de 3 meses a PlayStation Plus.',
                'precio_inicial' => 450.00,
                'fecha_realizacion' => now()->addDays(3),
            ],
            [
                'nombre_vendedor' => 'Ana Martínez',
                'descripcion' => 'Bicicleta de montaña Trek X-Caliber 8, suspensión delantera, cambios Shimano, neumáticos Maxxis casi nuevos.',
                'precio_inicial' => 800.00,
                'fecha_realizacion' => now()->addDays(10),
            ],
            [
                'nombre_vendedor' => 'Roberto Sánchez',
                'descripcion' => 'Cámara Canon EOS R5, lente RF 24-70mm f/2.8L, baterías extras y tarjetas de memoria. Equipo profesional completo.',
                'precio_inicial' => 3000.00,
                'fecha_realizacion' => now()->addDays(14),
            ],
        ];

        foreach ($subastas as $subastaData) {
            $subasta = Subasta::create($subastaData);

            // Crear ofertas de ejemplo para cada subasta
            $ofertas = [
                ['dni' => '12345678', 'monto' => $subastaData['precio_inicial'] + 50],
                ['dni' => '87654321', 'monto' => $subastaData['precio_inicial'] + 100],
                ['dni' => '11223344', 'monto' => $subastaData['precio_inicial'] + 150],
                ['dni' => '55667788', 'monto' => $subastaData['precio_inicial'] + 250],
            ];

            foreach ($ofertas as $ofertaData) {
                Oferta::create([
                    'subasta_id' => $subasta->id,
                    'dni' => $ofertaData['dni'],
                    'monto' => $ofertaData['monto'],
                ]);
            }
        }
    }
}
