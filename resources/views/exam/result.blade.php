<x-app-layout>
    @php
        $survey = $submission->survey;
        $settings = $survey->settings ?? [];
        $primaryColor = $settings['primary_color'] ?? '#4f46e5';
        $totalQuestions = $survey->questions->count();
        $score = $submission->score;
        $percentage = $totalQuestions > 0 ? round(($score / $totalQuestions) * 100) : 0;
        
        // Custom Styles
        $isPass = $percentage >= 50; // Simple pass/fail logic
        $statusColor = $isPass ? 'text-green-600' : 'text-red-600';
        $statusBg = $isPass ? 'bg-green-50 dark:bg-green-900/20' : 'bg-red-50 dark:bg-red-900/20';
        $statusBorder = $isPass ? 'border-green-200 dark:border-green-800' : 'border-red-200 dark:border-red-800';
    @endphp

    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-20">
        <!-- Brand Strip -->
        <div class="h-1.5 w-full sticky top-0 z-[60]" style="background-color: {{ $primaryColor }}"></div>

        <div class="py-8 px-4 max-w-4xl mx-auto">
            <!-- Header Card -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden mb-8">
                <div class="p-8 text-center">
                    <h1 class="text-2xl font-black text-gray-900 dark:text-gray-100 uppercase tracking-tight mb-2">{{ $survey->title }}</h1>
                    <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Submission Result</p>

                    <div class="mt-8 flex justify-center">
                        @if($showScore)
                            <div class="relative w-40 h-40 flex items-center justify-center rounded-full border-8 {{ $statusBorder }} {{ $statusBg }}">
                                <div class="text-center">
                                    <span class="block text-4xl font-black {{ $statusColor }}">{{ $score }}/{{ $totalQuestions }}</span>
                                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">{{ $percentage }}% Score</span>
                                </div>
                            </div>
                        @else
                            <div class="p-6 bg-blue-50 dark:bg-blue-900/20 rounded-2xl border border-blue-100 dark:border-blue-800">
                                <svg class="w-12 h-12 text-blue-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">Thank You!</h2>
                                <p class="text-gray-500 dark:text-gray-400 mt-2">Your submission has been recorded.</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                @if($showScore)
                    <div class="bg-gray-50 dark:bg-gray-900/50 p-4 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center text-xs font-bold text-gray-500 uppercase tracking-widest">
                        <span>Completed: {{ $submission->submitted_at->format('M d, Y • H:i') }}</span>
                        <span>Duration: {{ $submission->started_at->diffInMinutes($submission->submitted_at) }} mins</span>
                    </div>
                @endif
            </div>

            @if($showScore)
                <div class="space-y-6">
                    <h3 class="text-lg font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest pl-2 border-l-4" style="border-color: {{ $primaryColor }}">Detailed Breakdown</h3>

                    @foreach($survey->questions as $question)
                        @php
                            $userAnswer = $submission->answers->where('question_id', $question->id)->first();
                            $selectedOptionId = $userAnswer ? $userAnswer->selected_option_id : null;
                            $isCorrect = $selectedOptionId == $question->correct_option_id;
                            
                            $cardBorder = $isCorrect ? 'border-green-200 dark:border-green-900' : 'border-red-200 dark:border-red-900';
                            $iconBg = $isCorrect ? 'bg-green-100 text-green-600 dark:bg-green-900/50 dark:text-green-400' : 'bg-red-100 text-red-600 dark:bg-red-900/50 dark:text-red-400';
                            $icon = $isCorrect ? '✓' : '✕';
                        @endphp

                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border {{ $cardBorder }} overflow-hidden">
                            <div class="p-6 flex items-start gap-4">
                                <div class="flex-shrink-0 w-8 h-8 rounded-lg {{ $iconBg }} flex items-center justify-center font-black text-sm">
                                    {{ $icon }}
                                </div>
                                <div class="flex-1">
                                    <p class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $question->question_text }}</p>
                                    
                                    <div class="space-y-2">
                                        @foreach($question->options as $option)
                                            @php
                                                $isSelected = $option->id == $selectedOptionId;
                                                $isRealCorrect = $option->id == $question->correct_option_id;
                                                
                                                $optionClass = 'border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/30'; // Default
                                                $textClass = 'text-gray-600 dark:text-gray-400';

                                                if ($isSelected && $isRealCorrect) {
                                                    $optionClass = 'border-green-500 bg-green-50 dark:bg-green-900/30 ring-1 ring-green-500';
                                                    $textClass = 'text-green-800 dark:text-green-200 font-bold';
                                                } elseif ($isSelected && !$isRealCorrect) {
                                                    $optionClass = 'border-red-500 bg-red-50 dark:bg-red-900/30 ring-1 ring-red-500';
                                                    $textClass = 'text-red-800 dark:text-red-200 font-bold';
                                                } elseif ($isRealCorrect) {
                                                    $optionClass = 'border-green-500 bg-white dark:bg-gray-800 border-dashed';
                                                    $textClass = 'text-green-600 dark:text-green-400 font-bold';
                                                }
                                            @endphp

                                            <div class="p-3 rounded-lg border {{ $optionClass }} flex justify-between items-center text-sm {{ $textClass }}">
                                                <span>{{ $option->option_text }}</span>
                                                @if($isSelected)
                                                    <span class="text-xs uppercase font-black tracking-wider opacity-75">(You)</span>
                                                @endif
                                                @if($isRealCorrect && !$isSelected)
                                                    <span class="text-xs uppercase font-black tracking-wider opacity-75">(Correct)</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="mt-12 flex justify-center">
                <a href="{{ route('exam.history') }}" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-gray-800 hover:bg-gray-900 dark:bg-gray-700 dark:hover:bg-gray-600 shadow-lg transition-all">
                    Return to History
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
