<?php

namespace Database\Seeders;

use App\Models\Reaction;
use App\Models\Post;
use App\Models\Event;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class ReactionsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando reacciones y likes...');

        // Obtener datos existentes
        $posts = Post::all();
        $events = Event::all();
        $comments = Comment::all();
        $users = User::all();

        $reactions = [];
        $reactionTypes = ['like', 'love', 'laugh', 'wow', 'celebrate']; // Tipos positivos

        // Reacciones en Posts (más populares)
        foreach ($posts as $post) {
            $reactionCount = rand(8, 25); // Posts tienen más reacciones
            $usedUsers = [];
            
            for ($i = 0; $i < $reactionCount; $i++) {
                $user = $users->random();
                
                // Evitar que un usuario reaccione dos veces al mismo post
                if (in_array($user->id, $usedUsers)) continue;
                $usedUsers[] = $user->id;
                
                $reactions[] = [
                    'user_id' => $user->id,
                    'reactionable_type' => 'App\Models\Post',
                    'reactionable_id' => $post->id,
                    'type' => $reactionTypes[array_rand($reactionTypes)],
                    'created_at' => Carbon::now()->subDays(rand(0, 7)),
                    'updated_at' => Carbon::now()->subDays(rand(0, 7))
                ];
            }
        }

        // Reacciones en Events
        foreach ($events as $event) {
            $reactionCount = rand(5, 15);
            $usedUsers = [];
            
            for ($i = 0; $i < $reactionCount; $i++) {
                $user = $users->random();
                if (in_array($user->id, $usedUsers)) continue;
                $usedUsers[] = $user->id;
                
                $reactions[] = [
                    'user_id' => $user->id,
                    'reactionable_type' => 'App\Models\Event',
                    'reactionable_id' => $event->id,
                    'type' => $reactionTypes[array_rand($reactionTypes)],
                    'created_at' => Carbon::now()->subDays(rand(0, 5)),
                    'updated_at' => Carbon::now()->subDays(rand(0, 5))
                ];
            }
        }

        // Reacciones en Comments (solo algunos comentarios)
        foreach ($comments->take(20) as $comment) {
            $reactionCount = rand(1, 8);
            $usedUsers = [];
            
            for ($i = 0; $i < $reactionCount; $i++) {
                $user = $users->random();
                if (in_array($user->id, $usedUsers)) continue;
                $usedUsers[] = $user->id;
                
                $reactions[] = [
                    'user_id' => $user->id,
                    'reactionable_type' => 'App\Models\Comment',
                    'reactionable_id' => $comment->id,
                    'type' => 'like', // Comentarios principalmente con "like"
                    'created_at' => Carbon::now()->subDays(rand(0, 3)),
                    'updated_at' => Carbon::now()->subDays(rand(0, 3))
                ];
            }
        }

        $created = 0;
        foreach ($reactions as $reaction) {
            try {
                // Verificar si ya existe esta reacción
                $existing = Reaction::where([
                    'user_id' => $reaction['user_id'],
                    'reactionable_type' => $reaction['reactionable_type'],
                    'reactionable_id' => $reaction['reactionable_id']
                ])->first();
                
                if (!$existing) {
                    Reaction::create($reaction);
                    $created++;
                }
            } catch (Exception $e) {
                // Continuar si hay error
            }
        }

        $this->command->info("🎉 Reacciones creadas: {$created} reacciones");
        
        // Resumen por tipo de contenido
        $summary = Reaction::select('reactionable_type', DB::raw('count(*) as total'))
                          ->groupBy('reactionable_type')
                          ->get();
        
        $this->command->info("📈 Resumen por tipo:");
        foreach ($summary as $item) {
            $type = str_replace('App\Models\\', '', $item->reactionable_type);
            $this->command->info("   - {$type}: {$item->total} reacciones");
        }
        
        // Resumen por tipo de reacción
        $typeSummary = Reaction::select('type', DB::raw('count(*) as total'))
                              ->groupBy('type')
                              ->get();
        
        $this->command->info("❤️  Resumen por tipo de reacción:");
        foreach ($typeSummary as $item) {
            $this->command->info("   - {$item->type}: {$item->total}");
        }
    }
}