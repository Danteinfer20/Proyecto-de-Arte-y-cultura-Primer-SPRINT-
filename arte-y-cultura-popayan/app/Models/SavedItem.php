<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedItem extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'post_id', 'category'];
    
    public function user() { return $this->belongsTo(User::class); }
    public function post() { return $this->belongsTo(Post::class); }
    
    public static function getCategories() {
        return ['read_later' => 'Leer después', 'favorites' => 'Favoritos', 'inspiration' => 'Inspiración'];
    }
}