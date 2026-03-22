<?php

namespace App\Http\Controllers;

use App\Models\QuestionBankItem;
use App\Models\QuestionCategory;
use App\Models\QuestionTag;
use App\Models\Survey;
use Illuminate\Http\Request;

class SurveyQuestionBankController extends Controller
{
    public function index(Request $request, Survey $survey)
    {
        $this->authorize('update', $survey);

        $query = QuestionBankItem::query()
            ->with(['categories', 'tags']);

        if ($request->filled('category_id')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('question_categories.id', $request->category_id);
            });
        }

        if ($request->filled('tag_id')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('question_tags.id', $request->tag_id);
            });
        }

        if ($request->filled('search')) {
            $query->where('question_text', 'like', '%' . $request->search . '%');
        }

        $questions = $query->latest()->paginate(20)->withQueryString();
        
        $categories = QuestionCategory::all();
        $tags = QuestionTag::all();
        
        // Load IDs already in DB
        $dbSelectedIds = $survey->questionBankItems()->pluck('question_bank_items.id')->toArray();
        
        // Load IDs from request (draft selections during filtering/pagination)
        $requestSelectedIds = $request->input('selected_ids', []);
        if (is_string($requestSelectedIds)) {
            $requestSelectedIds = explode(',', $requestSelectedIds);
        }

        // Merge and unique
        $selectedIds = array_unique(array_merge($dbSelectedIds, array_map('intval', $requestSelectedIds)));

        return view('surveys.question-bank', compact('survey', 'questions', 'categories', 'tags', 'selectedIds'));
    }

    public function store(Request $request, Survey $survey)
    {
        $this->authorize('update', $survey);

        $validated = $request->validate([
            'questions' => 'nullable|array',
            'questions.*' => 'exists:question_bank_items,id',
        ]);

        $survey->questionBankItems()->sync($validated['questions'] ?? []);

        return redirect()
            ->route('surveys.show', $survey)
            ->with('success', 'Survey questions updated from bank.');
    }
}
