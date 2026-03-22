<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    // Policy: viewAny(Survey::class)
    $this->authorize('viewAny', Survey::class);

    $user = auth()->user();

    if ($user->hasRole('admin')) {
        // Admin sees everything
        $surveys = Survey::latest()->get();
    } elseif ($user->hasRole('teacher')) {
        // Teacher sees their own surveys
        $surveys = $user->surveys()->latest()->get();
    } else {
        // Participant (or others) sees only published surveys
        $surveys = Survey::where('is_published', true)->latest()->get();
    }

    return view('surveys.index', compact('surveys'));
}

public function create()
{
// Policy: create(Survey::class)
$this->authorize('create', Survey::class);

return view('surveys.create');
}

public function show(Survey $survey)
{
    $this->authorize('view', $survey);

    $survey->load(['questions.options', 'questionBankItems']);

    return view('surveys.show', compact('survey'));
}

public function store(Request $request)    {
		$this->authorize('create', Survey::class);

        $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'start_time' => 'required|date',
        'end_time' => 'required|date|after:start_time',
        'duration_minutes' => 'required|integer|min:1'
		]);

		auth()->user()->surveys()->create($validated);

		return redirect()->route('surveys.index')
			->with('success', 'Survey created successfully.');
    }

    public function destroy(Survey $survey)
    {
        $this->authorize('delete', $survey);
        
        $survey->delete();

        return redirect()->route('surveys.index')
            ->with('success', 'Survey deleted successfully.');
    }

	public function publish(Survey $survey)
	{
		$this->authorize('update', $survey);
	
		$directQuestionsCount = $survey->questions()->count();
        $bankItemsCount = $survey->questionBankItems()->count();

		if ($directQuestionsCount === 0 && $bankItemsCount === 0) {
			return back()->with('error', 'Survey must have at least 1 question before publishing.');
		}

        // If using Question Bank, create snapshot in 'questions' table
        if ($bankItemsCount > 0 && $directQuestionsCount === 0) {
            foreach ($survey->questionBankItems as $bankItem) {
                $questionSnapshot = $survey->questions()->create([
                    'question_text' => $bankItem->question_text,
                ]);

                $correctOptionId = null;

                foreach ($bankItem->options as $bankOption) {
                    $optionSnapshot = $questionSnapshot->options()->create([
                        'option_text' => $bankOption->option_text,
                        'is_correct' => $bankOption->is_correct,
                    ]);

                    if ($bankOption->is_correct) {
                        $correctOptionId = $optionSnapshot->id;
                    }
                }

                if ($correctOptionId) {
                    $questionSnapshot->update(['correct_option_id' => $correctOptionId]);
                }
            }
        }
	
		$survey->is_published = true;
		$survey->save();
	
		return back()->with('success', 'Survey published successfully with question snapshot.');
	}
	
    public function leaderboard(Survey $survey)
	{
		$this->authorize('view', $survey);
	
		$submissions = $survey->rankedSubmissions()->get();
	
		return view('surveys.leaderboard', compact('survey', 'submissions'));
	}

    public function editAppearance(Survey $survey)
    {
        $this->authorize('update', $survey);
        return view('surveys.appearance', compact('survey'));
    }

    public function updateAppearance(Request $request, Survey $survey)
    {
        $this->authorize('update', $survey);

        $validated = $request->validate([
            'settings.primary_color' => ['nullable', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'settings.welcome_message' => ['nullable', 'string', 'max:1000'],
            'settings.show_score_at_end' => ['nullable', 'boolean'],
            'settings.logo_url' => ['nullable', 'url'],
            'settings.logo_upload' => ['nullable', 'image', 'max:2048'],
            'settings.logo_source' => ['required', 'string', 'in:url,upload'],
            'settings.logo_size' => ['nullable', 'integer', 'min:20', 'max:500'],
            'settings.logo_align' => ['nullable', 'string', 'in:left,center,right'],
            'settings.show_logo' => ['nullable', 'boolean'],
            'settings.intro_font' => ['nullable', 'string'],
            'settings.intro_size' => ['nullable', 'string'],
            'settings.intro_color' => ['nullable', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'settings.intro_align' => ['nullable', 'string', 'in:left,center,right,justify'],
            'settings.intro_transform' => ['nullable', 'string', 'in:none,uppercase,lowercase,capitalize'],
            'settings.show_intro' => ['nullable', 'boolean'],
        ]);

        $settings = array_merge($survey->settings ?? [], $validated['settings'] ?? []);

        // Handle File Upload
        if ($request->hasFile('settings.logo_upload')) {
            $path = $request->file('settings.logo_upload')->store('logos', 'public');
            $settings['logo_path'] = '/storage/' . $path;
        }

        $survey->update([
            'settings' => $settings
        ]);

        return back()->with('success', 'Survey appearance updated successfully.');
    }

    public function importForm(Survey $survey)
    {
        $this->authorize('update', $survey);
        return view('surveys.import', compact('survey'));
    }

    public function importStore(Request $request, Survey $survey)
    {
        $this->authorize('update', $survey);

        $request->validate([
            'aiken_text' => ['required', 'string'],
        ]);

        $blocks = preg_split('/\n\s*\n/', trim($request->aiken_text));
        $itemIds = [];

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

            if (! $correctLetter || count($options) < 2) continue;

            $item = \App\Models\QuestionBankItem::create([
                'created_by' => auth()->id(),
                'question_text' => $questionText,
            ]);

            foreach ($options as $index => $optionText) {
                $letter = chr(65 + $index);
                \App\Models\QuestionBankOption::create([
                    'question_bank_item_id' => $item->id,
                    'option_text' => $optionText,
                    'is_correct' => $letter === $correctLetter,
                ]);
            }
            $itemIds[] = $item->id;
        }

        if (!empty($itemIds)) {
            $survey->questionBankItems()->attach($itemIds);
        }

        return redirect()->route('surveys.show', $survey)
            ->with('success', count($itemIds) . ' questions imported and linked to survey.');
    }
}
