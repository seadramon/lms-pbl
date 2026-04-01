<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['lesson_id', 'story', 'question', 'choice_a', 'choice_b', 'choice_c', 'choice_d', 'answer','urutan', 'filename'];

    public function lesson()
    {
    	return $this->belongsTo(Lesson::class, 'lesson_id', 'id');
    }
}
