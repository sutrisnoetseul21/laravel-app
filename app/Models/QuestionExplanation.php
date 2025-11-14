<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionExplanation extends Model
{
    protected $fillable = ['question_id', 'content', 'image'];
    //
}
