<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostMedia extends Model
{
    use HasFactory;
    protected $fillable = ['post_id', 'file_type', 'file_path', 'file_name', 'file_size', 'sort_order', 'alt_text', 'is_cover'];
    
    public function post() { return $this->belongsTo(Post::class); }
    
    public function getFileUrlAttribute() { return asset('storage/' . $this->file_path); }
    public function isImage() { return $this->file_type === 'image'; }
    public function isVideo() { return $this->file_type === 'video'; }
}