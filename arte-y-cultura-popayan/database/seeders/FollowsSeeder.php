<?php

namespace Database\Seeders;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FollowsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando relaciones de seguidores...');

        // Obtener usuarios existentes
        $admin = User::where('user_type', 'admin')->first();
        $organizers = User::where('user_type', 'organizer')->get();
        $artists = User::where('user_type', 'artist')->get();
        $customers = User::where('user_type', 'customer')->get();

        $allUsers = User::all();
        $follows = [];

        // 1. Organizadores siguen a artistas (para colaboraciones)
        foreach ($organizers as $organizer) {
            $artistCount = rand(2, 4);
            $followedArtists = $artists->random($artistCount);
            
            foreach ($followedArtists as $artist) {
                $follows[] = [
                    'follower_id' => $organizer->id,
                    'following_id' => $artist->id,
                    'status' => 'accepted',
                    'accepted_at' => Carbon::now()->subDays(rand(10, 30)),
                    'created_at' => Carbon::now()->subDays(rand(15, 45)),
                    'updated_at' => Carbon::now()->subDays(rand(5, 20))
                ];
            }
        }

        // 2. Clientes siguen a artistas y organizadores (como fans)
        foreach ($customers as $customer) {
            // Seguir algunos artistas
            $artistCount = rand(1, 3);
            $followedArtists = $artists->random($artistCount);
            
            foreach ($followedArtists as $artist) {
                $follows[] = [
                    'follower_id' => $customer->id,
                    'following_id' => $artist->id,
                    'status' => 'accepted',
                    'accepted_at' => Carbon::now()->subDays(rand(5, 20)),
                    'created_at' => Carbon::now()->subDays(rand(10, 30)),
                    'updated_at' => Carbon::now()->subDays(rand(3, 15))
                ];
            }

            // Seguir algunos organizadores
            $organizerCount = rand(1, 2);
            $followedOrganizers = $organizers->random($organizerCount);
            
            foreach ($followedOrganizers as $organizer) {
                $follows[] = [
                    'follower_id' => $customer->id,
                    'following_id' => $organizer->id,
                    'status' => 'accepted',
                    'accepted_at' => Carbon::now()->subDays(rand(5, 20)),
                    'created_at' => Carbon::now()->subDays(rand(10, 30)),
                    'updated_at' => Carbon::now()->subDays(rand(3, 15))
                ];
            }
        }

        // 3. Artistas se siguen entre sí (comunidad artística)
        foreach ($artists as $artist) {
            $otherArtists = $artists->where('id', '!=', $artist->id);
            $artistCount = rand(1, 2);
            $followedArtists = $otherArtists->random($artistCount);
            
            foreach ($followedArtists as $followedArtist) {
                $follows[] = [
                    'follower_id' => $artist->id,
                    'following_id' => $followedArtist->id,
                    'status' => 'accepted',
                    'accepted_at' => Carbon::now()->subDays(rand(20, 60)),
                    'created_at' => Carbon::now()->subDays(rand(25, 70)),
                    'updated_at' => Carbon::now()->subDays(rand(10, 30))
                ];
            }
        }

        // 4. Algunas solicitudes pendientes (para funcionalidad real)
        $pendingCount = 5;
        for ($i = 0; $i < $pendingCount; $i++) {
            $follower = $allUsers->random();
            $following = $allUsers->where('id', '!=', $follower->id)->random();
            
            $follows[] = [
                'follower_id' => $follower->id,
                'following_id' => $following->id,
                'status' => 'pending',
                'accepted_at' => null,
                'created_at' => Carbon::now()->subDays(rand(1, 7)),
                'updated_at' => Carbon::now()->subDays(rand(0, 3))
            ];
        }

        $created = 0;
        foreach ($follows as $follow) {
            try {
                // Verificar si ya existe esta relación
                $existing = Follow::where([
                    'follower_id' => $follow['follower_id'],
                    'following_id' => $follow['following_id']
                ])->first();
                
                if (!$existing) {
                    Follow::create($follow);
                    $created++;
                }
            } catch (\Exception $e) {
                // Continuar si hay error (posible auto-seguimiento)
            }
        }

        $this->command->info("🎉 Relaciones de seguimiento creadas: {$created} follows");

        // Resumen por tipo de usuario
        $this->command->info("📊 Resumen de relaciones:");
        
        // Seguidores por tipo
        $followerSummary = DB::select("
            SELECT u.user_type, COUNT(*) as total
            FROM follows f
            JOIN users u ON f.follower_id = u.id
            GROUP BY u.user_type
        ");
        
        $this->command->info("👤 Seguidores por tipo:");
        foreach ($followerSummary as $item) {
            $this->command->info("   - {$item->user_type}: {$item->total} seguidores activos");
        }

        // Seguidos por tipo
        $followingSummary = DB::select("
            SELECT u.user_type, COUNT(*) as total
            FROM follows f
            JOIN users u ON f.following_id = u.id
            GROUP BY u.user_type
        ");
        
        $this->command->info("🎯 Seguidos por tipo:");
        foreach ($followingSummary as $item) {
            $this->command->info("   - {$item->user_type}: {$item->total} usuarios seguidos");
        }

        // Resumen de estados
        $statusSummary = Follow::select('status', DB::raw('count(*) as total'))
                              ->groupBy('status')
                              ->get();
        
        $this->command->info("📈 Estados de follows:");
        foreach ($statusSummary as $item) {
            $this->command->info("   - {$item->status}: {$item->total}");
        }
    }
}