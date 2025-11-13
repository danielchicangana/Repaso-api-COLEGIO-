<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
   use HasFactory, ApiScopes;

    protected $fillable = ['name', 'email'];

    // Un profesor tiene muchos cursos
    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    // Un profesor recibe muchos mensajes
    public function messages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }


    // Listas blancas
protected $allowIncluded = ['courses', 'messages'];
protected $allowFilter = ['id', 'name', 'email'];
protected $allowSort = ['id', 'name', 'email', 'created_at'];

}
