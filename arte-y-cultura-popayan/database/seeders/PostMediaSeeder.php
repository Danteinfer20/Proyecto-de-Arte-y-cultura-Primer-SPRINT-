<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class PostMediaSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando medios para publicaciones...');

        $posts = Post::all();

        if ($posts->isEmpty()) {
            $this->command->error('❌ No hay publicaciones en la base de datos.');
            return;
        }

        $created = 0;
        $imageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileTypes = ['image', 'video', 'document'];

        foreach ($posts as $post) {
            // Determinar cuántos medios tendrá esta publicación (1-4 medios)
            $mediaCount = rand(1, 4);
            
            for ($i = 0; $i < $mediaCount; $i++) {
                $fileType = $fileTypes[array_rand($fileTypes)];
                $isFeatured = $i === 0; // El primer medio es destacado
                
                $mediaData = [
                    'post_id' => $post->id,
                    'file_type' => $fileType,
                    'mime_type' => $fileType === 'image' ? $imageTypes[array_rand($imageTypes)] : 'video/mp4',
                    'file_size' => rand(50000, 5000000), // 50KB - 5MB
                    'alt_text' => $this->generateAltText($post, $fileType),
                    'order_column' => $i + 1,
                    'is_featured' => $isFeatured,
                    'created_at' => $post->created_at,
                    'updated_at' => $post->updated_at
                ];

                // Generar file_path según el tipo
                $mediaData['file_path'] = $this->generateFilePath($post, $fileType, $i);
                
                DB::table('post_media')->insert($mediaData);
                $created++;
            }
            
            $this->command->info("   ✅ Post '{$post->title}': {$mediaCount} medios");
        }

        $this->command->info("🎉 Total medios creados: {$created}");
        $this->showStatistics();
    }

    private function generateAltText($post, $fileType)
    {
        $altTexts = [
            'image' => [
                "Imagen de {$post->title}",
                "Fotografía relacionada con {$post->title}",
                "Ilustración para la publicación {$post->title}",
                "Gráfico descriptivo de {$post->title}"
            ],
            'video' => [
                "Video demostrativo de {$post->title}",
                "Contenido multimedia para {$post->title}",
                "Video explicativo sobre {$post->title}",
                "Grabación relacionada con {$post->title}"
            ],
            'document' => [
                "Documento adjunto para {$post->title}",
                "Archivo PDF de {$post->title}",
                "Recurso descargable sobre {$post->title}",
                "Documentación complementaria"
            ]
        ];

        return $altTexts[$fileType][array_rand($altTexts[$fileType])];
    }

    private function generateFilePath($post, $fileType, $index)
    {
        $basePaths = [
            'image' => 'posts/images/',
            'video' => 'posts/videos/', 
            'document' => 'posts/documents/'
        ];

        $extensions = [
            'image' => ['.jpg', '.png', '.webp', '.gif'],
            'video' => ['.mp4', '.mov', '.avi'],
            'document' => ['.pdf', '.docx', '.txt']
        ];

        $basePath = $basePaths[$fileType];
        $extension = $extensions[$fileType][array_rand($extensions[$fileType])];
        // Crear un nombre de archivo único basado en el post y índice
        $slug = Str::slug($post->title);
        $timestamp = $post->created_at->format('Y_m_d_His');
        
        return $basePath . $slug . '_' . $timestamp . '_' . ($index + 1) . $extension;
        return $basePath . $slug . '_' . $timestamp . '_' . ($index + 1) . $extension;
    }

    private function showStatistics()
    {
        $this->command->info("\n📈 ESTADÍSTICAS DE MEDIOS:");
        
        $total = DB::table('post_media')->count();
        $this->command->info("   - Total medios: {$total}");
        
        // Estadísticas por tipo de archivo
        $typeStats = DB::table('post_media')
            ->groupBy('file_type')
            ->selectRaw('file_type, COUNT(*) as count')
            ->get();
            
        $this->command->info("   - Distribución por tipo:");
        foreach ($typeStats as $stat) {
            $percentage = number_format(($stat->count / $total) * 100, 1);
            $this->command->info("     • {$stat->file_type}: {$stat->count} ({$percentage}%)");
        }
        
        // Medios destacados
        $featuredCount = DB::table('post_media')->where('is_featured', true)->count();
        $this->command->info("   - Medios destacados: {$featuredCount}");
        
        // Posts sin medios (si los hay)
        $postsWithMedia = DB::table('post_media')->distinct('post_id')->count('post_id');
        $totalPosts = DB::table('posts')->count();
        $postsWithoutMedia = $totalPosts - $postsWithMedia;
        
        $this->command->info("   - Posts con medios: {$postsWithMedia}/{$totalPosts}");
        if ($postsWithoutMedia > 0) {
            $this->command->info("   - Posts sin medios: {$postsWithoutMedia}");
        }
        
        // Tamaño total de archivos
        $totalSize = DB::table('post_media')->sum('file_size');
        $this->command->info("   - Tamaño total: " . number_format($totalSize / 1048576, 2) . " MB");
    }
}