<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entry extends Model
{
    protected $table = 'entries';
    protected $primaryKey = 'entry_id';
    public $incrementing = true;
    protected $keyType = 'int';

    // Kolom yang dapat diisi
    protected $fillable = [
        'sanskrit_HK_word',
        'english_word',
        'devanagari_word',
        'sanskrit_iast_word',
        'sanskrit_grammar',
        'english_additional_info',
    ];

    // Relasi ke search_history
    public function searchHistory()
    {
        return $this->hasMany(SearchHistory::class, 'entry_id', 'entry_id');
    }
}
