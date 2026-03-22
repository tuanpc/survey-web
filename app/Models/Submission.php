<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
		'survey_id',
		'user_id',
		'email',
		'started_at',
		'submitted_at',
		'score',
		'question_order',
		'option_order'
	];
	
	protected $casts = [
        'question_order' => 'array',
		'option_order' => 'array',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];
	
	public function survey()
	{
		return $this->belongsTo(\App\Models\Survey::class);
	}
	
	public function user()
	{
		return $this->belongsTo(\App\Models\User::class);
	}
	
	public function answers()
	{
		return $this->hasMany(\App\Models\SubmissionAnswer::class);
	}
}
