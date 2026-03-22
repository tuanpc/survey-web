<?php

namespace App\Http\Controllers;

use App\Models\QuestionCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuestionCategoryController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', QuestionCategory::class);
        $categories = QuestionCategory::latest()->paginate(10);
        return view('question-bank.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', QuestionCategory::class);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:question_categories',
        ]);

        QuestionCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return back()->with('success', 'Category created successfully.');
    }

    public function destroy(QuestionCategory $question_bank_category)
    {
        $this->authorize('delete', $question_bank_category);
        $question_bank_category->delete();
        return back()->with('success', 'Category deleted successfully.');
    }
}
