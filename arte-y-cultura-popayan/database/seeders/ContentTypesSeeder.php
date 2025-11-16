<?php

namespace Database\Seeders;

use App\Models\ContentType;
use Exception;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContentTypesSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Iniciando ContentTypesSeeder...');

        // Primero limpiar la tabla
        DB::table('content_types')->delete();
        $this->command->info('✅ Tabla limpiada');

        $contentTypes = [
            [
                'name' => 'Noticia Cultural',
                'slug' => 'noticia-cultural',
                'description' => 'Noticias y anuncios del ámbito cultural',
                'icon' => '📢',
                'is_active' => true
            ],
            [
                'name' => 'Evento',
                'slug' => 'evento',
                'description' => 'Eventos culturales, conciertos, exposiciones',
                'icon' => '🎪',
                'is_active' => true
            ],
            [
                'name' => 'Obra de Arte',
                'slug' => 'obra-de-arte',
                'description' => 'Galería de obras artísticas',
                'icon' => '🖼️',
                'is_active' => true
            ],
            [
                'name' => 'Artista Destacado',
                'slug' => 'artista-destacado',
                'description' => 'Perfiles de artistas locales',
                'icon' => '👨‍🎨',
                'is_active' => true
            ],
            [
                'name' => 'Tutorial',
                'slug' => 'tutorial',
                'description' => 'Tutoriales y talleres artísticos',
                'icon' => '📚',
                'is_active' => true
            ]
        ];

        $created = 0;
        foreach ($contentTypes as $type) {
            try {
                ContentType::create($type);
                $this->command->info("✅ Creado: {$type['name']}");
                $created++;
            } catch (Exception $e) {
                $this->command->error("❌ Error creando {$type['name']}: " . $e->getMessage());
            }
        }

        $this->command->info("🎉 Total creados: {$created} de " . count($contentTypes));
        
        // Verificar en la base de datos
        $count = ContentType::count();
        $this->command->info("📊 Verificación BD: {$count} registros en content_types");
    }
}