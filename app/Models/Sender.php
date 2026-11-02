<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $full_name
 * @property string $email
 * @property string $subject
 * @property string $message
 */
class Sender extends Model
{
    protected $table = 'sender';
    protected $fillable = ['full_name', 'email', 'subject', 'message'];
    public $timestamps = false;
}
