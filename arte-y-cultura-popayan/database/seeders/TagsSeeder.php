<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando tags...');

        $tags = [
            ['name' => 'Pintura', 'slug' => 'pintura', 'color' => '#FF6B6B', 'is_active' => true],
            ['name' => 'Escultura', 'slug' => 'escultura', 'color' => '#4ECDC4', 'is_active' => true],
            ['name' => 'Fotografía', 'slug' => 'fotografia', 'color' => '#45B7D1', 'is_active' => true],
            ['name' => 'Música Andina', 'slug' => 'musica-andina', 'color' => '#96CEB4', 'is_active' => true],
            ['name' => 'Danza Folclórica', 'slug' => 'danza-folclorica', 'color' => '#FFEAA7', 'is_active' => true],
            ['name' => 'Teatro Callejero', 'slug' => 'teatro-callejero', 'color' => '#DDA0DD', 'is_active' => true],
            ['name' => 'Artesanías', 'slug' => 'artesanias', 'color' => '#FFA07A', 'is_active' => true],
            ['name' => 'Gastronomía Local', 'slug' => 'gastronomia-local', 'color' => '#FDCB6E', 'is_active' => true],
            ['name' => 'Patrimonio', 'slug' => 'patrimonio', 'color' => '#74B9FF', 'is_active' => true],
            ['name' => 'Festival', 'slug' => 'festival', 'color' => '#A29BFE', 'is_active' => true],
        ];

        $created = 0;
        foreach ($tags as $tag) {
            $existing = Tag::where('slug', $tag['slug'])->first();
            if (!$existing) {
                Tag::create($tag);
                $this->command->info("✅ Creado: {$tag['name']}");
                $created++;
            } else {
                $this->command->info("⏭️  Ya existe: {$tag['name']}");
            }
        }

        $this->command->info("🎉 Tags creados: {$created} nuevos de " . count($tags));
    }
}