<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
  use HasFactory, ApiScopes;

    protected $fillable = ['name', 'email'];

    // Un estudiante puede estar inscrito en muchos cursos
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments', 'student_id', 'course_id')
                    ->withTimestamps();
    }

    // Un estudiante puede enviar muchos mensajes
    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }
    // Listas blancas
protected $allowIncluded = ['courses', 'messages'];
protected $allowFilter = ['id', 'name', 'email'];
protected $allowSort = ['id', 'name', 'email', 'created_at'];

}
