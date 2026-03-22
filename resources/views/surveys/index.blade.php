<x-app-layout>
    <div class="p-6 max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Survey Management</h1>
            <a href="{{ route('surveys.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-semibold shadow-sm transition">
                + Create New Survey
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse($surveys as $survey)
                <div class="border p-6 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 mb-4">
                        <div>
                            <h2 class="font-bold text-xl text-gray-900 dark:text-gray-100">{{ $survey->title }}</h2>
                            <p class="text-gray-600 dark:text-gray-400 mt-1">{{ Str::limit($survey->description, 150) }}</p>
                        </div>
                        
                        @if($survey->is_published)
                            <div class="flex-shrink-0">
                                <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full dark:bg-green-900 dark:text-green-100 uppercase">
                                    Published
                                </span>
                            </div>
                        @else
                            <div class="flex-shrink-0">
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full dark:bg-yellow-900 dark:text-yellow-100 uppercase">
                                    Draft
                                </span>
                            </div>
                        @endif
                    </div>

                    @if($survey->is_published)
                        <div class="mb-6 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-md border dark:border-gray-700 flex flex-col md:flex-row items-center gap-3">
                            <span class="text-xs font-bold text-gray-500 uppercase flex-shrink-0">Exam Link:</span>
                            <div class="flex items-center w-full gap-2">
                                <input type="text" readonly value="{{ route('exam.show', $survey) }}" 
                                       id="link-{{ $survey->id }}"
                                       class="text-xs border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded w-full py-1.5 focus:ring-0">
                                <button onclick="copyToClipboard('link-{{ $survey->id }}')" 
                                        class="bg-blue-50 text-blue-700 hover:bg-blue-100 dark:bg-blue-900 dark:text-blue-200 border border-blue-200 dark:border-blue-800 px-4 py-1.5 rounded text-xs font-bold transition whitespace-nowrap">
                                    Copy Link
                                </button>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-wrap gap-2 items-center">
                        <a href="{{ route('surveys.show', $survey) }}"
                            class="bg-blue-600 text-white px-4 py-1.5 rounded text-sm font-medium hover:bg-blue-700 transition">
                            Details
                        </a>

                        <a href="{{ route('surveys.appearance.edit', $survey) }}"
                            class="bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200 px-4 py-1.5 rounded text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                            Appearance
                        </a>
                        
                        @if(!$survey->is_published)
                            <a href="{{ route('surveys.questions.create', $survey) }}"
                                class="bg-purple-600 text-white px-4 py-1.5 rounded text-sm font-medium hover:bg-purple-700 transition">
                                Add Q (Direct)
                            </a>
                            <a href="{{ route('surveys.question-bank.index', $survey) }}"
                                class="bg-indigo-600 text-white px-4 py-1.5 rounded text-sm font-medium hover:bg-indigo-700 transition">
                                Select from Bank
                            </a>
                            <a href="{{ route('surveys.import.form', $survey) }}"
                                class="bg-yellow-500 text-white px-4 py-1.5 rounded text-sm font-medium hover:bg-yellow-600 transition">
                                Import AIKEN
                            </a>
                            
                            <form method="POST" action="{{ route('surveys.publish', $survey) }}" class="inline">
                                @csrf
                                <button class="bg-green-600 text-white px-4 py-1.5 rounded text-sm font-medium hover:bg-green-700 transition shadow-sm">
                                    Publish
                                </button>
                            </form>
                        @endif
                        
                        @if($survey->is_published)
                            <a href="{{ route('surveys.leaderboard', $survey) }}"
                            class="bg-gray-700 text-white px-4 py-1.5 rounded text-sm font-medium hover:bg-gray-800 transition">
                                View Leaderboard
                            </a>
                        @endif

                        <div class="flex-grow"></div>

                        <!-- Delete Button -->
                        <form method="POST" action="{{ route('surveys.destroy', $survey) }}" 
                              onsubmit="return confirm('Are you sure you want to delete this survey? All associated data will be removed.');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 hover:text-red-700 px-3 py-1.5 text-sm font-bold transition">
                                Delete Survey
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white p-12 text-center rounded-lg shadow-sm border border-dashed border-gray-300">
                    <p class="text-gray-500">No surveys found. Create your first one to get started!</p>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        function copyToClipboard(id) {
            const input = document.getElementById(id);
            input.select();
            input.setSelectionRange(0, 99999); // For mobile devices
            navigator.clipboard.writeText(input.value).then(() => {
                const btn = input.nextElementSibling;
                const originalText = btn.textContent;
                btn.textContent = 'Copied!';
                btn.classList.add('bg-green-100', 'text-green-800', 'border-green-200');
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.classList.remove('bg-green-100', 'text-green-800', 'border-green-200');
                }, 2000);
            });
        }
    </script>
</x-app-layout>
