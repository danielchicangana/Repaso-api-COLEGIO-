<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = ['student_id', 'course_id', 'date_enrolled'];

    // Una inscripción pertenece a un estudiante
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    // Una inscripción pertenece a un curso
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
    // Listas blancas
protected $allowIncluded = ['student', 'course'];
protected $allowFilter = ['id', 'student_id', 'course_id', 'date_enrolled'];
protected $allowSort = ['id', 'student_id', 'course_id', 'date_enrolled', 'created_at'];

}
