<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class NotificationsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando notificaciones del sistema...');

        $users = User::all();
        
        if ($users->count() === 0) {
            $this->command->error('❌ No hay usuarios en la base de datos.');
            return;
        }

        $created = 0;
        $notificationTypes = [
            'event_reminder' => 'Recordatorio de evento',
            'new_follower' => 'Nuevo seguidor', 
            'event_invitation' => 'Invitación a evento',
            'comment_received' => 'Nuevo comentario',
            'system_announcement' => 'Anuncio del sistema',
            'content_approved' => 'Contenido aprobado',
            'welcome_message' => 'Mensaje de bienvenida'
        ];

        foreach ($users as $user) {
            // Crear entre 2-5 notificaciones por usuario
            $notificationCount = rand(2, 5);
            
            for ($i = 0; $i < $notificationCount; $i++) {
                $type = array_rand($notificationTypes);
                $isRead = (bool) rand(0, 1);
                $daysAgo = rand(0, 15);
                
                DB::table('notifications')->insert([
                    'user_id' => $user->id,
                    'type' => $type,
                    'title' => $this->generateTitle($type, $notificationTypes[$type]),
                    'message' => $this->generateMessage($type),
                    'notifiable_type' => 'App\Models\User', // ✅ COLUMNA REQUERIDA
                    'notifiable_id' => $user->id, // ✅ COLUMNA REQUERIDA
                    'is_read' => $isRead,
                    'data' => json_encode($this->generateData($type)), // ✅ data en lugar de metadata
                    'read_at' => $isRead ? now()->subDays(rand(0, $daysAgo)) : null,
                    'scheduled_at' => null,
                    'created_at' => now()->subDays($daysAgo),
                    'updated_at' => now()->subDays($daysAgo)
                ]);
                $created++;
            }
        }

        $this->command->info("✅ Notificaciones creadas: {$created}");
        $this->command->info("📊 Promedio por usuario: " . number_format($created / $users->count(), 1));
        
        // Mostrar estadísticas
        $this->showStatistics();
    }

    private function generateTitle($type, $typeName)
    {
        $titles = [
            'event_reminder' => [
                "⏰ Recordatorio: Evento próximamente",
                "📅 Tu evento está por comenzar", 
                "🎉 No te lo pierdas: Evento cercano"
            ],
            'new_follower' => [
                "👤 Tienes un nuevo seguidor",
                "¡Nueva conexión en la plataforma!",
                "Alguien te está siguiendo"
            ],
            'event_invitation' => [
                "📨 Invitación a evento especial",
                "¡Te han invitado a un evento!",
                "Invitación: Participa en este evento"
            ],
            'comment_received' => [
                "💬 Tienes un nuevo comentario", 
                "Alguien comentó en tu publicación",
                "Nueva interacción en tu contenido"
            ],
            'system_announcement' => [
                "📢 Anuncio importante",
                "Novedades en la plataforma", 
                "Actualización del sistema"
            ],
            'content_approved' => [
                "✅ Tu contenido fue aprobado",
                "Publicación aprobada exitosamente",
                "¡Tu contenido ya está visible!"
            ],
            'welcome_message' => [
                "👋 ¡Bienvenido a nuestra plataforma!",
                "Comienza tu journey cultural", 
                "Bienvenido a la comunidad artística"
            ]
        ];

        return $titles[$type][array_rand($titles[$type])];
    }

    private function generateMessage($type)
    {
        $messages = [
            'event_reminder' => "El evento 'Festival Cultural Popayán' comienza en 2 días. ¡Prepárate para disfrutar!",
            'new_follower' => "María González empezó a seguirte. Conéctate y descubre sus intereses culturales.",
            'event_invitation' => "Has sido invitado al 'Taller de Artesanías Locales'. Confirma tu asistencia.",
            'comment_received' => "Carlos Rodríguez comentó: '¡Excelente publicación sobre la cultura de Popayán!'",
            'system_announcement' => "Nueva actualización disponible: Mejoras en la experiencia de usuario.",
            'content_approved' => "Tu publicación sobre 'Arte Colonial' ha sido aprobada y está visible.",
            'welcome_message' => "Gracias por unirte a nuestra plataforma cultural. Explora eventos y artistas."
        ];

        return $messages[$type];
    }

    private function generateData($type)
    {
        $data = [
            'event_reminder' => ['event_id' => rand(1, 50), 'reminder_type' => '48_hours'],
            'new_follower' => ['follower_id' => rand(1, 20), 'action' => 'follow'],
            'event_invitation' => ['event_id' => rand(1, 50), 'inviter_id' => rand(1, 20)],
            'comment_received' => ['comment_id' => rand(100, 500), 'post_id' => rand(1, 100)],
            'system_announcement' => ['version' => '1.2.0', 'urgent' => false],
            'content_approved' => ['content_id' => rand(1, 100), 'content_type' => 'post'],
            'welcome_message' => ['campaign' => 'onboarding', 'step' => 1]
        ];

        return $data[$type];
    }

    private function showStatistics()
    {
        $this->command->info("\n📈 ESTADÍSTICAS:");
        
        $total = DB::table('notifications')->count();
        $read = DB::table('notifications')->where('is_read', true)->count();
        $unread = DB::table('notifications')->where('is_read', false)->count();
        
        $this->command->info("   - Total: {$total}");
        $this->command->info("   - Leídas: {$read} (" . number_format(($read/$total)*100, 1) . "%)");
        $this->command->info("   - No leídas: {$unread} (" . number_format(($unread/$total)*100, 1) . "%)");
        
        // Distribución por tipo
        $types = DB::table('notifications')
            ->groupBy('type')
            ->selectRaw('type, COUNT(*) as count')
            ->get();
            
        $this->command->info("   - Por tipo:");
        foreach ($types as $type) {
            $percentage = number_format(($type->count/$total)*100, 1);
            $this->command->info("     • {$type->type}: {$type->count} ({$percentage}%)");
        }
    }
}