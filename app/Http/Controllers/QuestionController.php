<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Survey $survey)
    {
        return view('questions.create', compact('survey'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Survey $survey)
    {
		//dd('STORE HIT');
		
        $validated = $request->validate([
        'question_text' => 'required|string',
        'options' => 'required|array|min:2',
        'options.*' => 'required|string',
        'correct_option' => 'required|integer|min:0'
    ]);

    $question = $survey->questions()->create([
        'question_text' => $validated['question_text']
    ]);

    foreach ($validated['options'] as $index => $optionText) {
        $option = $question->options()->create([
            'option_text' => $optionText
        ]);

        if ($index == $validated['correct_option']) {
            $question->update([
                'correct_option_id' => $option->id
            ]);
        }
    }

    return redirect()->route('surveys.show', $survey)
        ->with('success', 'Question added.');
    }
	
	public function importForm(Survey $survey)
	{
		return view('questions.import', compact('survey'));
	}
	
	public function importStore(Request $request, Survey $survey)
	{
		$request->validate([
			'aiken_text' => 'required|string'
		]);
	
		$blocks = preg_split('/\n\s*\n/', trim($request->aiken_text));
	
		foreach ($blocks as $block) {
	
			$lines = array_filter(array_map('trim', explode("\n", $block)));
	
			if (count($lines) < 3) continue;
	
			$questionText = array_shift($lines);
	
			$options = [];
			$correctLetter = null;
	
			foreach ($lines as $line) {
	
				if (str_starts_with($line, 'ANSWER:')) {
					$correctLetter = trim(str_replace('ANSWER:', '', $line));
				} else {
					if (preg_match('/^[A-D]\.\s*(.+)$/', $line, $matches)) {
						$options[] = $matches[1];
					}
				}
			}
	
			if (!$correctLetter || count($options) < 2) continue;
	
			$question = $survey->questions()->create([
				'question_text' => $questionText
			]);
	
			foreach ($options as $index => $optionText) {
	
				$option = $question->options()->create([
					'option_text' => $optionText
				]);
	
				if (chr(65 + $index) === $correctLetter) {
					$question->update([
						'correct_option_id' => $option->id
					]);
				}
			}
		}
	
		return redirect()->route('surveys.index')
			->with('success', 'AIKEN imported successfully.');
	}
	
    
}
