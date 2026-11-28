<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedback_messages';

    protected $fillable = [
        'name',
        'email',
        'message',
    ];
}