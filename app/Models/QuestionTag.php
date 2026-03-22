<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionTag extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    public function questions()
    {
        return $this->belongsToMany(
            QuestionBankItem::class,
            'question_tag_pivot'
        );
    }
}

