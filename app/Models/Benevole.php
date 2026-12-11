<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Benevole extends Model
{
    protected $table = 'benevoles';

    protected $fillable = [
        'sender_id',
    ];

    public $timestamps = false;

    public function sender(): BelongsTo
    {
        return $this->belongsTo(
            Sender::class,
            'sender_id'
        );
    }
}