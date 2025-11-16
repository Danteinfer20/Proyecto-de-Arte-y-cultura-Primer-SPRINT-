<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CommentsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando comentarios...');

        // Obtener datos existentes
        $posts = Post::all();
        $events = Event::all();
        $users = User::whereIn('user_type', ['customer', 'artist', 'organizer'])->get();

        $comments = [];

        // Comentarios en posts
        foreach ($posts as $post) {
            $commentCount = rand(2, 5);
            for ($i = 0; $i < $commentCount; $i++) {
                $user = $users->random();
                $comments[] = [
                    'user_id' => $user->id,
                    'commentable_type' => 'App\Models\Post',
                    'commentable_id' => $post->id,
                    'content' => $this->getRandomCommentContent($post->title, $user->name),
                    'parent_id' => null,
                    'depth' => 0,
                    'status' => 'approved',
                    'like_count' => rand(0, 10),
                    'reply_count' => 0,
                    'approved_at' => Carbon::now()->subDays(rand(0, 3)),
                    'created_at' => Carbon::now()->subDays(rand(1, 7)),
                    'updated_at' => Carbon::now()->subDays(rand(0, 2))
                ];
            }
        }

        // Comentarios en eventos
        foreach ($events as $event) {
            $commentCount = rand(3, 8);
            for ($i = 0; $i < $commentCount; $i++) {
                $user = $users->random();
                $comments[] = [
                    'user_id' => $user->id,
                    'commentable_type' => 'App\Models\Event',
                    'commentable_id' => $event->id,
                    'content' => $this->getRandomEventComment($event->title, $user->name),
                    'parent_id' => null,
                    'depth' => 0,
                    'status' => 'approved',
                    'like_count' => rand(0, 15),
                    'reply_count' => 0,
                    'approved_at' => Carbon::now()->subDays(rand(0, 2)),
                    'created_at' => Carbon::now()->subDays(rand(0, 5)),
                    'updated_at' => Carbon::now()->subDays(rand(0, 1))
                ];
            }
        }

        $created = 0;
        foreach ($comments as $comment) {
            try {
                Comment::create($comment);
                $created++;
            } catch (\Exception $e) {
                // Continuar si hay error de duplicado
            }
        }

        $this->command->info("🎉 Comentarios creados: {$created} comentarios");

        // Agregar algunas respuestas (comentarios hijos)
        $this->addReplies();
    }

    private function getRandomCommentContent($postTitle, $userName)
    {
        $comments = [
            "¡Excelente contenido! Me encanta aprender sobre la cultura de Popayán.",
            "Muy interesante {$postTitle}. ¿Habrá más información pronto?",
            "Como artista local, valoro mucho este tipo de publicaciones. ¡Gracias!",
            "¿Dónde puedo encontrar más obras como estas? Me encantaría visitar.",
            "¡Qué buena iniciativa! Popayán tiene tanto arte por descubrir.",
            "Me encantó este post. Compartiré con mis amigos interesados en el arte local.",
            "¿Tienen información sobre talleres para principiantes? Me interesa aprender.",
            "Como payanés, me enorgullece ver nuestra cultura representada así.",
            "¡Increíble trabajo! ¿Acceptan colaboraciones de nuevos artistas?",
            "Este contenido es justo lo que necesitaba para mi investigación cultural."
        ];
        
        return $comments[array_rand($comments)];
    }

    private function getRandomEventComment($eventTitle, $userName)
    {
        $comments = [
            "¡Ya confirmé mi asistencia! No me puedo perder {$eventTitle}.",
            "¿A qué hora recomiendan llegar para conseguir buen lugar?",
            "Llevaré a toda mi familia, parece un evento increíble.",
            "¿Habrá estacionamiento disponible cerca del lugar?",
            "¡Por fin un evento cultural en Popayán! Apoyemos estas iniciativas.",
            "¿El evento es apto para niños pequeños?",
            "Ya compartí en mis redes sociales, espero que asista mucha gente.",
            "¿Acceptan voluntarios para ayudar en el evento? Me encantaría participar.",
            "¡Qué emoción! Hace tiempo quería un evento como {$eventTitle} en la ciudad.",
            "¿Habrá venta de comida en el lugar o debo llevar?"
        ];
        
        return $comments[array_rand($comments)];
    }

    private function addReplies()
    {
        $this->command->info('🔄 Agregando respuestas a comentarios...');
        
        $parentComments = Comment::where('depth', 0)->get();
        $users = User::whereIn('user_type', ['customer', 'artist', 'organizer'])->get();
        
        $replyCount = 0;
        
        foreach ($parentComments->take(10) as $parentComment) {
            $replyCount = rand(1, 3);
            for ($i = 0; $i < $replyCount; $i++) {
                $user = $users->random();
                try {
                    Comment::create([
                        'user_id' => $user->id,
                        'commentable_type' => $parentComment->commentable_type,
                        'commentable_id' => $parentComment->commentable_id,
                        'content' => $this->getRandomReply(),
                        'parent_id' => $parentComment->id,
                        'depth' => 1,
                        'status' => 'approved',
                        'like_count' => rand(0, 5),
                        'reply_count' => 0,
                        'approved_at' => Carbon::now()->subDays(rand(0, 1)),
                        'created_at' => Carbon::now()->subDays(rand(0, 2)),
                        'updated_at' => Carbon::now()->subDays(rand(0, 1))
                    ]);
                    
                    // Actualizar contador de respuestas del comentario padre
                    $parentComment->increment('reply_count');
                    
                } catch (\Exception $e) {
                    // Continuar si hay error
                }
            }
        }
        
        $this->command->info("🎉 Respuestas agregadas: {$replyCount} respuestas");
    }

    private function getRandomReply()
    {
        $replies = [
            "¡Totalmente de acuerdo contigo!",
            "Buena pregunta, también me interesa saber eso.",
            "Gracias por compartir tu experiencia.",
            "Yo asistí el año pasado y fue espectacular.",
            "¿Alguien más va desde el norte de la ciudad?",
            "Excelente punto, no lo había considerado.",
            "¡Nos vemos allá entonces!",
            "¿Sabes si habrá repetición del evento?",
            "Comparto tu entusiasmo, será increíble.",
            "Gracias por la información adicional."
        ];
        
        return $replies[array_rand($replies)];
    }
}