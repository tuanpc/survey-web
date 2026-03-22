<x-app-layout>
    @php
        $settings = $survey->settings ?? [];
        $primaryColor = $settings['primary_color'] ?? '#4f46e5';
        $showLogo = $settings['show_logo'] ?? true;
        $logoSource = $settings['logo_source'] ?? 'url';
        $logoUrl = ($logoSource == 'upload' ? ($settings['logo_path'] ?? '') : ($settings['logo_url'] ?? ''));
        $logoSize = $settings['logo_size'] ?? '80';
        $logoAlign = $settings['logo_align'] ?? 'center';
        
        $showIntro = $settings['show_intro'] ?? true;
        $welcomeMessage = $settings['welcome_message'] ?? $survey->description;
        $introFont = $settings['intro_font'] ?? 'sans-serif';
        $introSize = $settings['intro_size'] ?? 'text-lg';
        $introColor = $settings['intro_color'] ?? '#4b5563';
        $introAlign = $settings['intro_align'] ?? 'left';
        $introTransform = $settings['intro_transform'] ?? 'none';

        $alignClass = ['left' => 'justify-start', 'center' => 'justify-center', 'right' => 'justify-end'][$logoAlign];
    @endphp

    @if($introFont && $introFont !== 'sans-serif')
        <link href="https://fonts.googleapis.com/css2?family={{ str_replace(' ', '+', $introFont) }}:wght@400;700&display=swap" rel="stylesheet">
    @endif

    <div class="py-12 px-4 max-w-3xl mx-auto">
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
            
            <!-- Header with Logo -->
            <div class="h-32 relative overflow-hidden flex items-center p-8 {{ $alignClass }}" style="background-color: {{ $primaryColor }}">
                <div class="absolute inset-0 opacity-10">
                    <svg class="w-full h-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0 100 C 20 0 50 0 100 100 Z"></path>
                    </svg>
                </div>
                @if($showLogo && $logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo" class="relative z-10 drop-shadow-md" style="height: {{ $logoSize }}px; width: auto;">
                @else
                    <span class="relative z-10 text-white/30 text-5xl font-black italic uppercase tracking-tighter">SURVEY</span>
                @endif
            </div>

            <div class="p-8 md:p-12 -mt-12 relative">
                @if($showIntro)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-sm border border-gray-100 dark:border-gray-700 mb-8">
                        <h1 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight mb-6 leading-tight border-b dark:border-gray-700 pb-4">
                            {{ $survey->title }}
                        </h1>
                        <div class="{{ $introSize }} leading-relaxed whitespace-pre-line" 
                             style="font-family: '{{ $introFont }}', sans-serif; color: {{ $introColor }}; text-align: {{ $introAlign }}; text-transform: {{ $introTransform }}">
                            {!! nl2br(e($welcomeMessage)) !!}
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-xl border border-gray-100 dark:border-gray-700" style="border-left: 4px solid {{ $primaryColor }}">
                        <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Time Limit</p>
                        <p class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $survey->duration_minutes }} <span class="text-sm font-medium text-gray-500">Mins</span></p>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-xl border border-gray-100 dark:border-gray-700">
                        <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Status</p>
                        <p class="text-xl font-bold text-green-600 dark:text-green-400 uppercase italic">Active</p>
                    </div>
                </div>

                <div class="flex flex-col gap-4">
                    <form method="POST" action="{{ route('exam.start', $survey) }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full text-white text-lg font-black py-5 rounded-2xl shadow-lg transition-all hover:scale-[1.02] active:scale-[0.98] uppercase tracking-widest" 
                                style="background-color: {{ $primaryColor }}; shadow-color: {{ $primaryColor }}40">
                            Start Exam Now
                        </button>
                    </form>

                    @if(auth()->user()?->hasRole('admin|teacher'))
                        <a href="{{ route('surveys.leaderboard', $survey) }}"
                           class="w-full text-center py-2 text-xs font-bold text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 uppercase tracking-[0.2em] transition-colors">
                            Admin: View Leaderboard
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
