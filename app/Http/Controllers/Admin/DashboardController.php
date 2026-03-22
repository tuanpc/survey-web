<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionBankItem;
use App\Models\Submission;
use App\Models\Survey;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', User::class); // Re-use Policy or specific role check if needed

        $stats = [
            'users' => User::count(),
            'surveys' => Survey::count(),
            'questions' => QuestionBankItem::count(),
            'submissions' => Submission::whereNotNull('submitted_at')->count(),
            'recent_submissions' => Submission::with(['user', 'survey'])
                ->whereNotNull('submitted_at')
                ->latest('submitted_at')
                ->take(5)
                ->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
