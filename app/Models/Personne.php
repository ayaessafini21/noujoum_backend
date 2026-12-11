<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Personne extends Model
{
    protected $table = 'personne';

    protected $fillable = [
        'full_name',
        'email',
    ];

    public $timestamps = true;

    public function senders(): HasMany
    {
        return $this->hasMany(Sender::class, 'personne_id');
    }
}