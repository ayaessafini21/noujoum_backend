<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sender extends Model
{
    protected $table = 'sender';

    protected $fillable = [
        'personne_id',
        'subject',
        'message',
        'category',
        'other_profile',
    ];

    public $timestamps = true;

    public function personne(): BelongsTo
    {
        return $this->belongsTo(
            Personne::class,
            'personne_id'
        );
    }

    public function partenaire(): HasOne
    {
        return $this->hasOne(
            Partenaire::class,
            'sender_id'
        );
    }

    public function beneficiaire(): HasOne
    {
        return $this->hasOne(
            Beneficiaire::class,
            'sender_id'
        );
    }

    public function benevole(): HasOne
    {
        return $this->hasOne(
            Benevole::class,
            'sender_id'
        );
    }

    public function journaliste(): HasOne
    {
        return $this->hasOne(
            Journaliste::class,
            'sender_id'
        );
    }
}