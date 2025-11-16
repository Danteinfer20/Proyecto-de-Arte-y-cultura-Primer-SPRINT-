<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Event;
use App\Models\Comment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ActivityLogsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando logs de actividad...');

        $users = User::all();
        $posts = Post::all();
        $events = Event::all();
        $comments = Comment::all();

        if ($users->isEmpty()) {
            $this->command->error('❌ No hay usuarios en la base de datos.');
            return;
        }

        $created = 0;
        $activityTypes = [
            'post_created', 'post_updated', 'post_deleted',
            'event_created', 'event_updated', 'event_registered',
            'comment_created', 'comment_updated', 'comment_deleted',
            'user_registered', 'user_updated_profile', 'user_logged_in',
            'content_liked', 'content_shared', 'profile_visited'
        ];

        foreach ($users as $user) {
            // Crear 3-8 logs de actividad por usuario
            $logCount = rand(3, 8);
            
            for ($i = 0; $i < $logCount; $i++) {
                $activityType = $activityTypes[array_rand($activityTypes)];
                $daysAgo = rand(0, 30);
                
                // Configuración base del log
                $logData = [
                    'user_id' => $user->id,
                    'event_type' => $activityType,
                    'description' => $this->generateDescription($activityType, $user),
                    'ip_address' => $this->generateIpAddress(),
                    'user_agent' => $this->generateUserAgent(),
                    'performed_at' => now()->subDays($daysAgo)->subHours(rand(1, 23)),
                    'created_at' => now()->subDays($daysAgo),
                    'updated_at' => now()->subDays($daysAgo)
                ];

                // SIEMPRE proporcionar loggable_type y loggable_id
                $this->setLoggableData($logData, $activityType, $user, $posts, $events, $comments);
                
                DB::table('activity_logs')->insert($logData);
                $created++;
            }
        }

        $this->command->info("✅ Logs de actividad creados: {$created}");
        $this->showStatistics();
    }

    private function generateDescription($activityType, $user)
    {
        $descriptions = [
            'post_created' => "{$user->name} creó una nueva publicación",
            'post_updated' => "{$user->name} actualizó una publicación",
            'post_deleted' => "{$user->name} eliminó una publicación",
            'event_created' => "{$user->name} creó un nuevo evento",
            'event_updated' => "{$user->name} actualizó un evento",
            'event_registered' => "{$user->name} se registró en un evento",
            'comment_created' => "{$user->name} comentó en una publicación",
            'comment_updated' => "{$user->name} editó un comentario",
            'comment_deleted' => "{$user->name} eliminó un comentario",
            'user_registered' => "{$user->name} se registró en la plataforma",
            'user_updated_profile' => "{$user->name} actualizó su perfil",
            'user_logged_in' => "{$user->name} inició sesión",
            'content_liked' => "{$user->name} dio like a un contenido",
            'content_shared' => "{$user->name} compartió un contenido",
            'profile_visited' => "{$user->name} visitó un perfil"
        ];

        return $descriptions[$activityType];
    }

    private function setLoggableData(&$logData, $activityType, $user, $posts, $events, $comments)
    {
        // Por defecto, usar el usuario como loggable
        $logData['loggable_type'] = 'App\Models\User';
        $logData['loggable_id'] = $user->id;
        $logData['properties'] = json_encode(['action' => $activityType]);

        switch ($activityType) {
            case 'post_created':
            case 'post_updated':
            case 'post_deleted':
                if ($posts->isNotEmpty()) {
                    $post = $posts->random();
                    $logData['loggable_type'] = 'App\Models\Post';
                    $logData['properties'] = json_encode([
                        'action' => $activityType,
                        'post_title' => $post->title,
                        'post_slug' => Str::slug($post->title)
                    ]);
                }
                break;

            case 'event_created':
            case 'event_updated':
            case 'event_registered':
                if ($events->isNotEmpty()) {
                    $event = $events->random();
                    $logData['loggable_type'] = 'App\Models\Event';
                    $logData['loggable_id'] = $event->id;
                    $properties = [
                        'action' => $activityType,
                        'event_title' => $event->title
                    ];
                    if ($event->date) {
                        $properties['event_date'] = $event->date->toDateString();
                    }
                    $logData['properties'] = json_encode($properties);
                }
                break;

            case 'comment_created':
            case 'comment_updated':
            case 'comment_deleted':
                if ($comments->isNotEmpty()) {
                    $comment = $comments->random();
                    $logData['loggable_type'] = 'App\Models\Comment';
                    $logData['loggable_id'] = $comment->id;
                    $logData['properties'] = json_encode([
                        'action' => $activityType,
                        'comment_preview' => substr($comment->content, 0, 50) . '...'
                    ]);
                }
                break;

            case 'content_liked':
            case 'content_shared':
                $contentTypes = ['App\Models\Post', 'App\Models\Event'];
                $logData['loggable_type'] = $contentTypes[array_rand($contentTypes)];
                $logData['loggable_id'] = rand(1, 50);
                break;

            case 'profile_visited':
                // Cuando visita un perfil, el loggable es el perfil visitado
                $visitedUser = User::where('id', '!=', $user->id)->inRandomOrder()->first();
                if ($visitedUser) {
                    $logData['loggable_type'] = 'App\Models\User';
                    $logData['loggable_id'] = $visitedUser->id;
                    $logData['properties'] = json_encode([
                        'action' => $activityType,
                        'visited_user' => $visitedUser->name
                    ]);
                }
                break;
        }

        // Asegurar que old_values y new_values tengan valores por defecto
        $logData['old_values'] = json_encode([]);
        $logData['new_values'] = json_encode([]);
    }

    private function generateIpAddress()
    {
        $ips = [
            '190.80.120.45', '181.129.75.62', '186.84.120.33',
            '200.93.210.15', '190.242.119.28', '181.177.225.10'
        ];
        return $ips[array_rand($ips)];
    }

    private function generateUserAgent()
    {
        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/91.0.4472.124 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 Safari/605.1.15',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
        ];
        return $userAgents[array_rand($userAgents)];
    }

    private function showStatistics()
    {
        $this->command->info("\n📈 ESTADÍSTICAS DE ACTIVIDAD:");
        
        $total = DB::table('activity_logs')->count();
        $this->command->info("   - Total logs: {$total}");
        
        $activityTypes = DB::table('activity_logs')
            ->groupBy('event_type')
            ->selectRaw('event_type, COUNT(*) as count')
            ->orderBy('count', 'DESC')
            ->limit(5)
            ->get();
            
        $this->command->info("   - Top 5 actividades:");
        foreach ($activityTypes as $type) {
            $percentage = number_format(($type->count / $total) * 100, 1);
            $this->command->info("     • {$type->event_type}: {$type->count} ({$percentage}%)");
        }
    }
}