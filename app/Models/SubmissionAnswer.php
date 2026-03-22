<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionAnswer extends Model
{
    protected $fillable = [
		'submission_id',
		'question_id',
		'selected_option_id'
	];
	
	public function submission()
	{
		return $this->belongsTo(\App\Models\Submission::class);
	}
	
	public function question()
	{
		return $this->belongsTo(\App\Models\Question::class);
	}
	
	public function selectedOption()
	{
		return $this->belongsTo(\App\Models\QuestionOption::class, 'selected_option_id');
	}
}
