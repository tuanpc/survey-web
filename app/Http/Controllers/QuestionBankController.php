<?php

namespace App\Http\Controllers;

use App\Models\QuestionBankItem;
use App\Models\QuestionBankOption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionBankController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', QuestionBankItem::class);

        $query = QuestionBankItem::query()
            ->with(['creator', 'categories', 'tags'])
            ->latest();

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

        $questions = $query->paginate(15)->withQueryString();
        
        $categories = \App\Models\QuestionCategory::all();
        $tags = \App\Models\QuestionTag::all();

        return view('question-bank.index', compact('questions', 'categories', 'tags'));
    }

    public function create(): View
    {
        $this->authorize('create', QuestionBankItem::class);

        $categories = \App\Models\QuestionCategory::all();
        $tags = \App\Models\QuestionTag::all();

        return view('question-bank.create', compact('categories', 'tags'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', QuestionBankItem::class);

        $validated = $request->validate([
            'question_text' => ['required', 'string'],
            'options' => ['required', 'array', 'min:2'],
            'options.*' => ['required', 'string'],
            'correct_option' => ['required', 'integer', 'min:0'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['exists:question_categories,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:question_tags,id'],
        ]);

        $item = QuestionBankItem::create([
            'created_by' => $request->user()->id,
            'question_text' => $validated['question_text'],
        ]);

        foreach ($validated['options'] as $index => $optionText) {
            QuestionBankOption::create([
                'question_bank_item_id' => $item->id,
                'option_text' => $optionText,
                'is_correct' => $index === (int)$validated['correct_option'],
            ]);
        }

        if (!empty($validated['categories'])) {
            $item->categories()->sync($validated['categories']);
        }

        if (!empty($validated['tags'])) {
            $item->tags()->sync($validated['tags']);
        }

        return redirect()
            ->route('question-bank.index')
            ->with('success', 'Question added to bank.');
    }

    public function bulkUpdate(Request $request): RedirectResponse
    {
        $this->authorize('create', QuestionBankItem::class);

        $validated = $request->validate([
            'question_ids' => ['required', 'array'],
            'question_ids.*' => ['exists:question_bank_items,id'],
            'action' => ['required', 'string'],
            'bulk_category_id' => ['nullable', 'exists:question_categories,id'],
            'bulk_tag_id' => ['nullable', 'exists:question_tags,id'],
        ]);

        $items = QuestionBankItem::whereIn('id', $validated['question_ids'])->get();
        $count = 0;

        foreach ($items as $item) {
            if ($validated['action'] === 'assign_category' && $request->filled('bulk_category_id')) {
                $item->categories()->syncWithoutDetaching([$validated['bulk_category_id']]);
                $count++;
            } elseif ($validated['action'] === 'assign_tag' && $request->filled('bulk_tag_id')) {
                $item->tags()->syncWithoutDetaching([$validated['bulk_tag_id']]);
                $count++;
            }
        }

        return redirect()
            ->back()
            ->with('success', "Bulk action applied to $count items successfully.");
    }

    public function destroy(QuestionBankItem $question_bank): RedirectResponse
    {
        $this->authorize('delete', $questionBankItem);

        $questionBankItem->delete();

        return redirect()
            ->route('question-bank.index')
            ->with('success', 'Question removed from bank.');
    }

    public function edit(QuestionBankItem $question_bank): View
    {
        $this->authorize('update', $question_bank);

        $categories = \App\Models\QuestionCategory::all();
        $tags = \App\Models\QuestionTag::all();
        
        $question_bank->load(['options', 'categories', 'tags']);

        return view('question-bank.edit', compact('question_bank', 'categories', 'tags'));
    }

    public function update(Request $request, QuestionBankItem $question_bank): RedirectResponse
    {
        $this->authorize('update', $question_bank);

        $validated = $request->validate([
            'question_text' => ['required', 'string'],
            'options' => ['required', 'array', 'min:2'],
            'options.*' => ['required', 'string'],
            'correct_option' => ['required', 'integer', 'min:0'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['exists:question_categories,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:question_tags,id'],
        ]);

        $question_bank->update([
            'question_text' => $validated['question_text'],
        ]);

        // Update options (simple delete and recreate for simplicity)
        $question_bank->options()->delete();
        foreach ($validated['options'] as $index => $optionText) {
            QuestionBankOption::create([
                'question_bank_item_id' => $question_bank->id,
                'option_text' => $optionText,
                'is_correct' => $index === (int)$validated['correct_option'],
            ]);
        }

        $question_bank->categories()->sync($validated['categories'] ?? []);
        $question_bank->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('question-bank.index')
            ->with('success', 'Question updated successfully.');
    }

    public function importForm(): View
    {
        $this->authorize('create', QuestionBankItem::class);

        $categories = \App\Models\QuestionCategory::all();
        $tags = \App\Models\QuestionTag::all();

        return view('question-bank.import', compact('categories', 'tags'));
    }

    public function importStore(Request $request): RedirectResponse
    {
        $this->authorize('create', QuestionBankItem::class);

        $request->validate([
            'aiken_text' => ['required', 'string'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['exists:question_categories,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:question_tags,id'],
        ]);

        $blocks = preg_split('/\n\s*\n/', trim($request->aiken_text));
        $count = 0;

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

            $item = QuestionBankItem::create([
                'created_by' => $request->user()->id,
                'question_text' => $questionText,
            ]);

            foreach ($options as $index => $optionText) {
                $letter = chr(65 + $index);
                QuestionBankOption::create([
                    'question_bank_item_id' => $item->id,
                    'option_text' => $optionText,
                    'is_correct' => $letter === $correctLetter,
                ]);
            }

            if ($request->filled('categories')) {
                $item->categories()->sync($request->categories);
            }
            if ($request->filled('tags')) {
                $item->tags()->sync($request->tags);
            }
            $count++;
        }

        return redirect()
            ->route('question-bank.index')
            ->with('success', "$count questions imported with selected categories/tags.");
    }
}

