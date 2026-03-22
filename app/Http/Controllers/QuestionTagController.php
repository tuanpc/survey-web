<?php

namespace App\Http\Controllers;

use App\Models\QuestionTag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuestionTagController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', QuestionTag::class);
        $tags = QuestionTag::latest()->paginate(10);
        return view('question-bank.tags.index', compact('tags'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', QuestionTag::class);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:question_tags',
        ]);

        QuestionTag::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return back()->with('success', 'Tag created successfully.');
    }

    public function destroy(QuestionTag $question_bank_tag)
    {
        $this->authorize('delete', $question_bank_tag);
        $question_bank_tag->delete();
        return back()->with('success', 'Tag deleted successfully.');
    }
}
