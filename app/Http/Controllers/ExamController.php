<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\Submission;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function show(Survey $survey)
	{
		if (!$survey->is_published) {
			abort(403);
		}
	
		return view('exam.show', compact('survey'));
	}
	
	public function start(Request $request, Survey $survey)
	{		
		//anti-hack
		$existingSubmission = $survey->submissions()
			->where('user_id', auth()->id())
			->whereNull('submitted_at')
			->first();		
		if ($existingSubmission) {
			return redirect()->route('exam.take', $existingSubmission);
		}
		
		if (!$survey->is_published) {
			abort(403);
		}		
		
		$questionIds = $survey->questions()
			->pluck('id')
			->toArray();
		shuffle($questionIds);
	
		$optionOrder = [];

		foreach ($survey->questions as $question) {
		
			$optionIds = $question->options()
				->pluck('id')
				->toArray();
		
			shuffle($optionIds);		
			$optionOrder[$question->id] = $optionIds;
		}
		
		$submission = $survey->submissions()->create([
			'user_id' => auth()->id(),
			'email' => auth()->user()->email ?? null,
			'started_at' => now(),
			'question_order' => $questionIds,
			'option_order' => $optionOrder
		]);
	
		return redirect()->route('exam.take', $submission);
	}
	
	public function take(Submission $submission)
	{
		if ($submission->user_id !== auth()->id()) {
			abort(403);
		}
	
		if ($submission->submitted_at) {
			return redirect()->route('exam.show', $submission->survey)
				->with('error', 'This exam has already been submitted.');
		}
	
		$submission->load('survey.questions.options');
	
		$questionIds = $submission->question_order ?? [];
	
		$questions = \App\Models\Question::whereIn('id', $questionIds)
			->with('options')
			->get()
			->sortBy(function ($q) use ($questionIds) {
				return array_search($q->id, $questionIds);
			});
			
		$duration = $submission->survey->duration_minutes;

		$endTime = $submission->started_at->addMinutes($duration);		
		$remainingSeconds = now()->diffInSeconds($endTime, false);		
		if ($remainingSeconds < 0) {
			$remainingSeconds = 0;
		}
		
		$optionOrder = $submission->option_order ?? [];
	
		return view('exam.take', compact(
			'submission',
			'questions',
			'remainingSeconds',
			'optionOrder'
		));
	}
	
	public function submit(Request $request, Submission $submission)
	{
		$submission->load('survey.questions.options');
		
		if ($submission->user_id !== auth()->id()) {
			abort(403);
		}

        if ($submission->submitted_at) {
            return redirect()->route('exam.show', $submission->survey)
                ->with('error', 'This exam has already been submitted.');
        }
		
		$duration = $submission->survey->duration_minutes;
		$timeLimit = $submission->started_at->copy()->addMinutes($duration);
		$score = 0;
        
        // Ensure we handle time limit properly (late submissions are capped at timeLimit)
        $submitTime = now()->greaterThan($timeLimit->addSeconds(5)) // Give 5s grace for network
            ? $timeLimit 
            : now();
		
		foreach ($submission->survey->questions as $question) {
			$selectedOptionId = $request->input("answers.{$question->id}");
		
			if ($selectedOptionId) {
				$submission->answers()->create([
					'question_id' => $question->id,
					'selected_option_id' => $selectedOptionId
				]);

				if ($selectedOptionId == $question->correct_option_id) {
					$score++;
				}
			}
		}
		
		$submission->update([
            'score' => $score,
            'submitted_at' => $submitTime
        ]);
		
		return redirect()->route('exam.result', $submission)
			->with('success', 'Exam submitted successfully.');
	}

    public function result(Submission $submission)
    {
        if ($submission->user_id !== auth()->id() && !auth()->user()->hasRole(['admin', 'teacher'])) {
            abort(403);
        }

        if (!$submission->submitted_at) {
            return redirect()->route('exam.take', $submission);
        }

        $submission->load(['survey.questions.options', 'answers']);
        
        // Respect the "Show Score" setting
        $showScore = $submission->survey->settings['show_score_at_end'] ?? true;

        // If user is Admin/Teacher, always show details
        if (auth()->user()->hasRole(['admin', 'teacher'])) {
            $showScore = true;
        }

        return view('exam.result', compact('submission', 'showScore'));
    }

    public function history()
    {
        $submissions = Submission::where('user_id', auth()->id())
            ->with('survey')
            ->whereNotNull('submitted_at')
            ->latest('submitted_at')
            ->get();

        return view('exam.history', compact('submissions'));
    }
}
