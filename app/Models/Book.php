<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'authors_id', 'editorials_id'];

    public function author()
    {
        return $this->belongsTo(Author::class, 'authors_id');
    }

    public function editorial()
    {
        return $this->belongsTo(Editorial::class, 'editorials_id');
    }
}