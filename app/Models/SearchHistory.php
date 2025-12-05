<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchHistory extends Model
{
    protected $table = 'search_history';
    protected $primaryKey = 'search_id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    // Kolom yang bisa diisi
    protected $fillable = [
        'user_id',
        'entry_id',
        'search_time',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Relasi ke Entry
    public function entry()
    {
        return $this->belongsTo(Entry::class, 'entry_id', 'entry_id');
    }
}
