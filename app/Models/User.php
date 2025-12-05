<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $incrementing = true;
    protected $keyType = 'int';
    
    protected $fillable = [
        'username',
        'password',
        'email',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    // Cast atribut
    protected $casts = [
        'user_id' => 'integer',
    ];

    // Relasi ke search_history
    public function searchHistory()
    {
        return $this->hasMany(SearchHistory::class, 'user_id', 'user_id');
    }
}
