<x-app-layout>
    <div class="p-6 max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-2xl font-semibold">Select Questions for: {{ $survey->title }}</h1>
                <p class="text-gray-500 text-sm">Choose questions from the global Question Bank.</p>
            </div>
            <a href="{{ route('surveys.show', $survey) }}" class="text-blue-600 hover:underline text-sm font-medium">Back to Survey</a>
        </div>

        <!-- Filter Bar -->
        <div class="mb-6 bg-white dark:bg-gray-800 p-4 rounded shadow-sm border border-gray-100 dark:border-gray-700">
            <form action="{{ route('surveys.question-bank.index', $survey) }}" method="GET" id="filter-form" class="flex flex-col md:flex-row gap-4 items-end">
                <div class="flex-1 w-full">
                    <label class="block text-xs font-medium text-gray-500 mb-1 uppercase">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Question text..." 
                           class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md text-sm shadow-sm focus:ring-blue-500">
                </div>

                <div class="w-full md:w-48">
                    <label class="block text-xs font-medium text-gray-500 mb-1 uppercase">Category</label>
                    <select name="category_id" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md text-sm shadow-sm focus:ring-blue-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full md:w-48">
                    <label class="block text-xs font-medium text-gray-500 mb-1 uppercase">Tag</label>
                    <select name="tag_id" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md text-sm shadow-sm focus:ring-blue-500">
                        <option value="">All Tags</option>
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" {{ request('tag_id') == $tag->id ? 'selected' : '' }}>
                                #{{ $tag->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Hidden inputs for current selections to persist across filtering/pagination -->
                <div id="filter-selected-ids"></div>

                <div class="flex gap-2 w-full md:w-auto">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-blue-700 transition">
                        Filter
                    </button>
                    <a href="{{ route('surveys.question-bank.index', $survey) }}" class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded text-sm font-medium hover:bg-gray-300 transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <form action="{{ route('surveys.question-bank.store', $survey) }}" method="POST" id="main-selection-form">
            @csrf
            
            <div class="bg-white dark:bg-gray-800 rounded shadow-sm divide-y divide-gray-200 dark:divide-gray-700 border dark:border-gray-700">
                <div class="p-3 bg-gray-50 dark:bg-gray-700 flex items-center justify-between sticky top-0 z-10 border-b dark:border-gray-600 rounded-t">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-300">
                            Total {{ $questions->total() }} questions found
                        </span>
                        <div class="text-blue-600 dark:text-blue-400 font-bold text-sm bg-blue-50 dark:bg-blue-900/30 px-3 py-1 rounded-full border border-blue-100 dark:border-blue-800">
                             <span id="global-selected-count">{{ count($selectedIds) }}</span> selected in total
                        </div>
                    </div>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-1.5 rounded text-sm font-bold shadow-sm transition">
                        Save Selected Questions
                    </button>
                </div>

                <!-- Hidden inputs to track globally selected IDs that are NOT on the current page -->
                <div id="hidden-selected-container">
                    @foreach($selectedIds as $id)
                        @if(!$questions->contains('id', $id))
                            <input type="hidden" name="questions[]" value="{{ $id }}" data-id="{{ $id }}">
                        @endif
                    @endforeach
                </div>

                @forelse ($questions as $question)
                    <div class="p-4 flex items-start gap-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition cursor-pointer" onclick="document.getElementById('q_{{ $question->id }}').click()">
                        <div class="flex items-center h-5">
                            <input id="q_{{ $question->id }}" 
                                   name="questions[]" 
                                   type="checkbox" 
                                   value="{{ $question->id }}" 
                                   {{ in_array($question->id, $selectedIds) ? 'checked' : '' }}
                                   class="question-checkbox focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded"
                                   onclick="event.stopPropagation()">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                {{ $question->question_text }}
                            </p>
                            <div class="mt-1 flex flex-wrap gap-2">
                                @foreach($question->categories as $category)
                                    <span class="px-2 py-0.5 bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 text-xs rounded-full border border-blue-100 dark:border-blue-800">
                                        {{ $category->name }}
                                    </span>
                                @endforeach
                                @foreach($question->tags as $tag)
                                    <span class="px-2 py-0.5 bg-gray-50 text-gray-700 dark:bg-gray-800 dark:text-gray-300 text-xs rounded-full border border-gray-100 dark:border-gray-700">
                                        #{{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-gray-500 dark:text-gray-400">
                        No questions in bank match your criteria.
                    </div>
                @endforelse
            </div>

            <div class="mt-6 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="w-full md:w-auto">
                    {{ $questions->links() }}
                </div>
                <button type="submit" class="w-full md:w-auto bg-green-600 hover:bg-green-700 text-white px-8 py-2 rounded font-bold shadow-md transition">
                    Save Selected Questions
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.question-checkbox');
            const globalCountEl = document.getElementById('global-selected-count');
            const filterForm = document.getElementById('filter-form');
            const hiddenContainer = document.getElementById('hidden-selected-container');
            const filterSelectedIdsEl = document.getElementById('filter-selected-ids');

            function getSelectedIds() {
                // Get IDs from checkboxes
                const pageIds = Array.from(document.querySelectorAll('.question-checkbox:checked')).map(cb => cb.value);
                // Get IDs from hidden inputs (those not on current page)
                const hiddenIds = Array.from(document.querySelectorAll('#hidden-selected-container input')).map(input => input.value);
                return [...new Set([...pageIds, ...hiddenIds])];
            }

            function updateCount() {
                globalCountEl.textContent = getSelectedIds().length;
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', updateCount);
            });

            // Before filtering, inject current selected IDs into the GET request
            filterForm.addEventListener('submit', function(e) {
                const ids = getSelectedIds();
                filterSelectedIdsEl.innerHTML = ''; // clear old ones
                
                ids.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'selected_ids[]';
                    input.value = id;
                    filterSelectedIdsEl.appendChild(input);
                });
            });

            // Handle pagination links - inject selected_ids into pagination URLs
            const paginationLinks = document.querySelectorAll('nav a');
            paginationLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    const ids = getSelectedIds();
                    if (ids.length > 0) {
                        e.preventDefault();
                        const url = new URL(this.href);
                        url.searchParams.delete('selected_ids[]'); // remove old ones
                        ids.forEach(id => url.searchParams.append('selected_ids[]', id));
                        window.location.href = url.toString();
                    }
                });
            });
        });
    </script>
</x-app-layout>
