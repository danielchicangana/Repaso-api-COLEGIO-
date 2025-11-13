<?php

namespace App\Models;
use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = ['sender_id', 'receiver_id', 'content', 'is_read'];

    // El mensaje pertenece a un estudiante (remitente)
    public function sender()
    {
        return $this->belongsTo(Student::class, 'sender_id');
    }

    // El mensaje pertenece a un profesor (receptor)
    public function receiver()
    {
        return $this->belongsTo(Teacher::class, 'receiver_id');
    }
    // Listas blancas
protected $allowIncluded = ['sender', 'receiver'];
protected $allowFilter = ['id', 'sender_id', 'receiver_id', 'is_read', 'created_at'];
protected $allowSort = ['id', 'sender_id', 'receiver_id', 'is_read', 'created_at'];

}
