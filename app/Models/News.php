<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $social_platform
 * @property string $post_name
 * @property string $post_link
 * @property string $date_posted
 * @property string $time_posted
 * @property string $delai
 * @property string $image_url
 * @property string $description
 */

class News extends Model
{
    protected $table = 'actualites';
    public $timestamps = false;
}