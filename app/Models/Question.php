<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
		'survey_id',
		'question_text',
		'correct_option_id',
	];
	
	public function survey()
	{
		return $this->belongsTo(\App\Models\Survey::class);
	}
	
	public function options()
	{
		return $this->hasMany(\App\Models\QuestionOption::class);
	}
	
	public function correctOption()
	{
		return $this->belongsTo(\App\Models\QuestionOption::class, 'correct_option_id');
	}
}
