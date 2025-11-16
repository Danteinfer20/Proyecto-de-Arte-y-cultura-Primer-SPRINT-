<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Artes Visuales',
                'slug' => 'artes-visuales',
                'description' => 'Pintura, escultura, dibujo y fotografía',
                'is_active' => true,
                'order_column' => 1
            ],
            [
                'name' => 'Música',
                'slug' => 'musica', 
                'description' => 'Conciertos, festivales y eventos musicales',
                'is_active' => true,
                'order_column' => 2
            ],
            [
                'name' => 'Teatro',
                'slug' => 'teatro',
                'description' => 'Obras teatrales, dramaturgia y performance',
                'is_active' => true,
                'order_column' => 3
            ],
            [
                'name' => 'Danza',
                'slug' => 'danza',
                'description' => 'Ballet, danza contemporánea y folclórica',
                'is_active' => true,
                'order_column' => 4
            ],
            [
                'name' => 'Literatura', 
                'slug' => 'literatura',
                'description' => 'Poesía, narrativa y eventos literarios',
                'is_active' => true,
                'order_column' => 5
            ],
            [
                'name' => 'Artesanías',
                'slug' => 'artesanias',
                'description' => 'Artesanías tradicionales y contemporáneas',
                'is_active' => true,
                'order_column' => 6
            ],
            [
                'name' => 'Patrimonio Cultural',
                'slug' => 'patrimonio-cultural',
                'description' => 'Patrimonio, historia y tradiciones de Popayán',
                'is_active' => true,
                'order_column' => 7
            ],
            [
                'name' => 'Gastronomía',
                'slug' => 'gastronomia',
                'description' => 'Cocina tradicional y eventos gastronómicos',
                'is_active' => true,
                'order_column' => 8
            ]
        ];

        foreach ($categories as $category) {
            // Crear sin el campo type
            Category::create($category);
        }

        $this->command->info('✅ 8 categorías de arte y cultura creadas exitosamente!');
    }
}