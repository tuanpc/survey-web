<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
		'user_id',
		'title',
		'description',
		'start_time',
		'end_time',
		'duration_minutes',
		'is_published',
        'settings',
	];

    protected $casts = [
        'settings' => 'array',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_published' => 'boolean',
    ];
	
	public function user()
	{
		return $this->belongsTo(\App\Models\User::class);
	}
	
	public function questions()
	{
		return $this->hasMany(\App\Models\Question::class);
	}
	
	public function submissions()
	{
		return $this->hasMany(\App\Models\Submission::class);
	}
	
	public function questionBankItems()
	{
		return $this->belongsToMany(
			QuestionBankItem::class,
			'question_bank_survey'
		)->withTimestamps();
	}
	
	public function rankedSubmissions()
	{
		return $this->submissions()
			->whereNotNull('submitted_at')
			->orderByDesc('score')
			->orderBy('submitted_at');
	}
}
