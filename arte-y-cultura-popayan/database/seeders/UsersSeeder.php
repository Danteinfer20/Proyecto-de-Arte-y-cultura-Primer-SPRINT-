<?php

namespace Database\Seeders;

use App\Models\User;
use Exception;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Iniciando UsersSeeder...');

        // Limpiar tabla (excepto si quieres mantener algunos usuarios)
        // DB::table('users')->delete();

        $users = [
            // ADMINISTRADOR
            [
                'name' => 'Administrador Sistema',
                'username' => 'admin',
                'email' => 'admin@artepopayan.com',
                'password' => Hash::make('admin123'),
                'user_type' => 'admin',
                'bio' => 'Administrador principal del sistema de arte y cultura de Popayán',
                'phone' => '602 123 4567',
                'is_active' => true,
                'email_verified_at' => now()
            ],
            // ORGANIZADORES (gestores culturales)
            [
                'name' => 'María González',
                'username' => 'mariag',
                'email' => 'maria.gonzalez@culturapopayan.com',
                'password' => Hash::make('password123'),
                'user_type' => 'organizer',
                'bio' => 'Gestora cultural con 10 años de experiencia en organización de eventos',
                'phone' => '602 234 5678',
                'is_active' => true,
                'email_verified_at' => now()
            ],
            [
                'name' => 'Carlos Rodríguez',
                'username' => 'carlosr',
                'email' => 'carlos.rodriguez@teatromunicipal.com',
                'password' => Hash::make('password123'),
                'user_type' => 'organizer',
                'bio' => 'Director del Teatro Municipal de Popayán',
                'phone' => '602 345 6789',
                'is_active' => true,
                'email_verified_at' => now()
            ],
            // ARTISTAS
            [
                'name' => 'Ana Martínez',
                'username' => 'anamart',
                'email' => 'ana.martinez@artista.com',
                'password' => Hash::make('password123'),
                'user_type' => 'artist',
                'bio' => 'Pintora local especializada en acuarela y paisajes de Popayán',
                'phone' => '602 456 7890',
                'is_active' => true,
                'email_verified_at' => now()
            ],
            [
                'name' => 'Javier López',
                'username' => 'javierl',
                'email' => 'javier.lopez@musico.com',
                'password' => Hash::make('password123'),
                'user_type' => 'artist',
                'bio' => 'Músico y compositor, director de la Orquesta Sinfónica de Popayán',
                'phone' => '602 567 8901',
                'is_active' => true,
                'email_verified_at' => now()
            ],
            [
                'name' => 'Laura Torres',
                'username' => 'laurator',
                'email' => 'laura.torres@danza.com',
                'password' => Hash::make('password123'),
                'user_type' => 'artist',
                'bio' => 'Bailarina y coreógrafa especializada en danza contemporánea',
                'phone' => '602 678 9012',
                'is_active' => true,
                'email_verified_at' => now()
            ],
            [
                'name' => 'Roberto Silva',
                'username' => 'robertos',
                'email' => 'roberto.silva@artesano.com',
                'password' => Hash::make('password123'),
                'user_type' => 'artist',
                'bio' => 'Artesano especializado en cerámica y tejidos tradicionales',
                'phone' => '602 789 0123',
                'is_active' => true,
                'email_verified_at' => now()
            ],
            // CLIENTES/VISITANTES
            [
                'name' => 'Pedro Sánchez',
                'username' => 'pedros',
                'email' => 'pedro.sanchez@visitante.com',
                'password' => Hash::make('password123'),
                'user_type' => 'customer',
                'bio' => 'Amante del arte y la cultura local',
                'phone' => '602 890 1234',
                'is_active' => true,
                'email_verified_at' => now()
            ],
            [
                'name' => 'Sofía Ramírez',
                'username' => 'sofiar',
                'email' => 'sofia.ramirez@estudiante.com',
                'password' => Hash::make('password123'),
                'user_type' => 'customer',
                'bio' => 'Estudiante de arte en la Universidad del Cauca',
                'phone' => '602 901 2345',
                'is_active' => true,
                'email_verified_at' => now()
            ],
            [
                'name' => 'David Mendoza',
                'username' => 'davidm',
                'email' => 'david.mendoza@turista.com',
                'password' => Hash::make('password123'),
                'user_type' => 'customer',
                'bio' => 'Turista interesado en la riqueza cultural de Popayán',
                'phone' => '602 012 3456',
                'is_active' => true,
                'email_verified_at' => now()
            ]
        ];

        $created = 0;
        foreach ($users as $user) {
            try {
                // Verificar si el usuario ya existe
                $existingUser = User::where('email', $user['email'])->first();
                if (!$existingUser) {
                    User::create($user);
                    $this->command->info("✅ Creado: {$user['name']} ({$user['user_type']})");
                    $created++;
                } else {
                    $this->command->info("⏭️  Saltado: {$user['name']} ya existe");
                }
            } catch (Exception $e) {
                $this->command->error("❌ Error creando {$user['name']}: " . $e->getMessage());
            }
        }

        $this->command->info("🎉 Total usuarios creados: {$created} de " . count($users));
        $this->command->info("📊 Verificación BD: " . User::count() . " registros en users");
        
        // Mostrar resumen por tipo de usuario
        $summary = User::select('user_type', DB::raw('count(*) as total'))
                      ->groupBy('user_type')
                      ->get();
        
        $this->command->info("📈 Resumen por tipo:");
        foreach ($summary as $item) {
            $this->command->info("   - {$item->user_type}: {$item->total} usuarios");
        }
    }
}