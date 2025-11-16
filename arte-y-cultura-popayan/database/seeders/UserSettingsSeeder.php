<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSettingsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando configuraciones de usuario...');

        $users = User::all();
        
        if ($users->count() === 0) {
            $this->command->error('❌ No hay usuarios en la base de datos.');
            return;
        }

        $created = 0;

        foreach ($users as $user) {
            // Verificar si ya tiene configuración
            $existing = UserSetting::where('user_id', $user->id)->first();
            
            if (!$existing) {
                UserSetting::create([
                    'user_id' => $user->id,
                    'email_notifications' => (bool) rand(0, 1),
                    'push_notifications' => (bool) rand(0, 1),
                    'sms_notifications' => (bool) rand(0, 1),
                    'show_email_public' => (bool) rand(0, 1),
                    'show_phone_public' => (bool) rand(0, 1),
                    'privacy_level' => ['public', 'friends', 'private'][rand(0, 2)], // ✅ VALORES CORRECTOS
                    'timezone' => 'America/Bogota',
                    'language' => 'es',
                    'notification_preferences' => json_encode([
                        'new_followers' => (bool) rand(0, 1),
                        'comments' => (bool) rand(0, 1),
                        'event_reminders' => (bool) rand(0, 1),
                        'nearby_events' => (bool) rand(0, 1),
                    ]),
                    'ui_preferences' => json_encode([
                        'theme' => ['light', 'dark', 'auto'][rand(0, 2)],
                        'font_size' => ['small', 'medium', 'large'][rand(0, 2)],
                        'compact_mode' => (bool) rand(0, 1),
                    ]),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $created++;
            }
        }

        $this->command->info("✅ Configuraciones creadas: {$created} de {$users->count()} usuarios");
        $this->command->info("🎯 Usuarios sin configuración: " . ($users->count() - $created));
        
        if ($created > 0) {
            $this->command->info("📊 Distribución de privacy_level:");
            $levels = UserSetting::groupBy('privacy_level')
                ->selectRaw('privacy_level, COUNT(*) as count')
                ->get();
            
            foreach ($levels as $level) {
                $this->command->info("   - {$level->privacy_level}: {$level->count} usuarios");
            }
        }
    }
}

