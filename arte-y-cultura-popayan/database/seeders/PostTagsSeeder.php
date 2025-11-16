<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class PostTagsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Asignando etiquetas a publicaciones...');

        $posts = Post::all();
        $tags = Tag::all();

        if ($posts->isEmpty() || $tags->isEmpty()) {
            $this->command->error('❌ Se necesitan publicaciones y etiquetas.');
            return;
        }

        $created = 0;

        foreach ($posts as $post) {
            // Determinar cuántas etiquetas tendrá esta publicación (1-5 etiquetas)
            $tagCount = rand(1, min(5, $tags->count()));
            
            // Mezclar etiquetas y tomar una muestra única
            $postTags = $tags->shuffle()->take($tagCount);
            
            foreach ($postTags as $tag) {
                // Verificar si ya tiene esta etiqueta
                $existing = DB::table('post_tags')
                    ->where('post_id', $post->id)
                    ->where('tag_id', $tag->id)
                    ->first();
                
                if (!$existing) {
                    DB::table('post_tags')->insert([
                        'post_id' => $post->id,
                        'tag_id' => $tag->id,
                        'created_at' => $post->created_at,
                        'updated_at' => $post->updated_at
                    ]);
                    $created++;
                }
            }
            
            $this->command->info("   ✅ Post '{$post->title}': {$postTags->count()} etiquetas");
        }

        $this->command->info("🎉 Total relaciones creadas: {$created}");
        $this->showStatistics();
    }

    private function showStatistics()
    {
        $this->command->info("\n📈 ESTADÍSTICAS DE ETIQUETAS:");
        
        $totalRelations = DB::table('post_tags')->count();
        $this->command->info("   - Total relaciones post-tag: {$totalRelations}");
        
        // Posts con más etiquetas
        $mostTaggedPosts = DB::table('post_tags')
            ->join('posts', 'post_tags.post_id', '=', 'posts.id')
            ->groupBy('posts.id', 'posts.title')
            ->selectRaw('posts.title, COUNT(*) as tag_count')
            ->orderBy('tag_count', 'DESC')
            ->limit(3)
            ->get();
            
        $this->command->info("   - Posts con más etiquetas:");
        foreach ($mostTaggedPosts as $post) {
            $this->command->info("     • {$post->title}: {$post->tag_count} etiquetas");
        }
        
        // Etiquetas más populares
        $popularTags = DB::table('post_tags')
            ->join('tags', 'post_tags.tag_id', '=', 'tags.id')
            ->groupBy('tags.id', 'tags.name')
            ->selectRaw('tags.name, COUNT(*) as usage_count')
            ->orderBy('usage_count', 'DESC')
            ->limit(5)
            ->get();
            
        $this->command->info("   - Etiquetas más populares:");
        foreach ($popularTags as $tag) {
            $percentage = number_format(($tag->usage_count / $totalRelations) * 100, 1);
            $this->command->info("     • {$tag->name}: {$tag->usage_count} usos ({$percentage}%)");
        }
        
        // Posts sin etiquetas
        $postsWithTags = DB::table('post_tags')->distinct('post_id')->count('post_id');
        $totalPosts = DB::table('posts')->count();
        $postsWithoutTags = $totalPosts - $postsWithTags;
        
        $this->command->info("   - Posts con etiquetas: {$postsWithTags}/{$totalPosts}");
        if ($postsWithoutTags > 0) {
            $this->command->info("   - Posts sin etiquetas: {$postsWithoutTags}");
        }
    }
}