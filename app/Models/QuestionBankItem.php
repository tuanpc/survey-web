<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionBankItem extends Model
{
    protected $fillable = [
        'created_by',
        'question_text',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function options()
    {
        return $this->hasMany(QuestionBankOption::class);
    }

    public function categories()
    {
        return $this->belongsToMany(
            QuestionCategory::class,
            'question_category_pivot'
        );
    }

    public function tags()
    {
        return $this->belongsToMany(
            QuestionTag::class,
            'question_tag_pivot'
        );
    }

    public function surveys()
    {
        return $this->belongsToMany(
            Survey::class,
            'question_bank_survey'
        )->withTimestamps();
    }
}

