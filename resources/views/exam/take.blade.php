<x-app-layout>
    @php
        $settings = $submission->survey->settings ?? [];
        $primaryColor = $settings['primary_color'] ?? '#4f46e5';
    @endphp

    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-20">
        <!-- Brand Strip -->
        <div class="h-1.5 w-full sticky top-0 z-[60]" style="background-color: {{ $primaryColor }}"></div>

        <div class="py-8 px-4 max-w-4xl mx-auto">
            <!-- Header: Sticky Timer & Title -->
            <div class="sticky top-1.5 z-50 bg-white/90 dark:bg-gray-900/90 backdrop-blur-md border-b dark:border-gray-800 -mx-4 px-6 py-4 mb-10 flex items-center justify-between shadow-sm">
                <div>
                    <h1 class="text-xl font-black text-gray-900 dark:text-gray-100 tracking-tight truncate max-w-[200px] md:max-w-md italic uppercase">
                        {{ $submission->survey->title }}
                    </h1>
                </div>
                <div class="flex items-center gap-4 bg-gray-100 dark:bg-gray-800 px-4 py-2 rounded-2xl border dark:border-gray-700">
                    <svg class="w-5 h-5 text-red-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span id="timer" class="text-2xl font-mono font-black text-gray-900 dark:text-gray-100 tabular-nums leading-none">00:00</span>
                </div>
            </div>

            <form id="exam-form" method="POST" action="{{ route('exam.submit', $submission) }}" class="space-y-10">
                @csrf

                @foreach($questions as $question)
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-all duration-500 hover:shadow-xl group">
                        <div class="p-6 border-b border-gray-50 dark:border-gray-700 flex items-start gap-4">
                            <span class="flex-shrink-0 w-10 h-10 rounded-2xl flex items-center justify-center font-black text-lg transition-transform group-hover:rotate-12" 
                                  style="background-color: {{ $primaryColor }}15; color: {{ $primaryColor }}; border: 2px solid {{ $primaryColor }}30">
                                {{ $loop->iteration }}
                            </span>
                            <div class="pt-1">
                                <p class="text-xl font-bold text-gray-900 dark:text-gray-100 leading-tight italic">
                                    {{ $question->question_text }}
                                </p>
                            </div>
                        </div>

                        <div class="p-6 grid grid-cols-1 gap-3">
                            @php
                                $orderedOptionIds = $optionOrder[$question->id] ?? [];
                                $orderedOptions = $question->options
                                    ->whereIn('id', $orderedOptionIds)
                                    ->sortBy(fn($opt) => array_search($opt->id, $orderedOptionIds));
                            @endphp

                            @foreach($orderedOptions as $option)
                                <label class="relative flex items-center p-5 rounded-2xl border-2 border-gray-100 dark:border-gray-700 cursor-pointer transition-all hover:bg-gray-50 dark:hover:bg-gray-700/50 has-[:checked]:border-current"
                                       style="--tw-border-opacity: 1; border-color: inherit;">
                                    <input type="radio"
                                           name="answers[{{ $question->id }}]"
                                           value="{{ $option->id }}"
                                           class="w-6 h-6 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-900 transition-all"
                                           style="color: {{ $primaryColor }}; --tw-ring-color: {{ $primaryColor }}">
                                    <span class="ml-4 text-lg font-bold text-gray-600 dark:text-gray-400 peer-checked:text-gray-900 dark:peer-checked:text-gray-100 transition-colors">
                                        {{ $option->option_text }}
                                    </span>
                                    
                                    <!-- Dynamic border color hack for Tailwind with inline style -->
                                    <script>
                                        document.currentScript.parentElement.style.borderColor = 'transparent';
                                        const input = document.currentScript.parentElement.querySelector('input');
                                        input.addEventListener('change', (e) => {
                                            const labels = document.querySelectorAll('input[name="answers[{{ $question->id }}]"]');
                                            labels.forEach(i => i.parentElement.style.borderColor = 'transparent');
                                            if(e.target.checked) e.target.parentElement.style.borderColor = '{{ $primaryColor }}';
                                        });
                                    </script>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="pt-10 flex flex-col items-center gap-4">
                    <button type="submit" 
                            onclick="return confirm('Ready to finalize your answers?')"
                            class="w-full md:w-auto text-white text-xl font-black px-20 py-5 rounded-2xl shadow-2xl transition-all hover:scale-105 active:scale-95 focus:outline-none uppercase tracking-[0.2em]"
                            style="background-color: {{ $primaryColor }}; shadow-color: {{ $primaryColor }}60">
                        Submit My Exam
                    </button>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest italic">Double check your answers before submitting</p>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let duration = parseInt({{ $remainingSeconds }});
            let timerDisplay = document.getElementById('timer');
            let form = document.getElementById('exam-form');

            let countdown = setInterval(function() {
                let minutes = Math.floor(duration / 60);
                let seconds = duration % 60;
                
                timerDisplay.textContent = minutes.toString().padStart(2, '0') + ":" + seconds.toString().padStart(2, '0');

                if (duration <= 0) {
                    clearInterval(countdown);
                    timerDisplay.textContent = "00:00";
                    form.submit();
                }
                duration--;
            }, 1000);
        });
    </script>
</x-app-layout>
