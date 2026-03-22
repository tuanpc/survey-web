<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionBankOption extends Model
{
    protected $fillable = [
        'question_bank_item_id',
        'option_text',
        'is_correct',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    public function question()
    {
        return $this->belongsTo(QuestionBankItem::class, 'question_bank_item_id');
    }
}

