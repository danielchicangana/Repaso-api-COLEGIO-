<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = ['title', 'description', 'teacher_id'];

    // Un curso pertenece a un profesor
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    // Un curso tiene muchos estudiantes (relación muchos a muchos)
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments', 'course_id', 'student_id')
                    ->withTimestamps();
    }

    // Un curso tiene muchas inscripciones
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'course_id');
    }
    // Listas blancas
protected $allowIncluded = ['teacher', 'students', 'enrollments'];
protected $allowFilter = ['id', 'title', 'description', 'teacher_id'];
protected $allowSort = ['id', 'title', 'teacher_id', 'created_at'];

}
