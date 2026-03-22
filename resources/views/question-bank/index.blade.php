<x-app-layout>
    <div class="p-6 max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">Question Bank</h1>

            <div class="space-x-2">
                <a href="{{ route('question-bank-categories.index') }}"
                   class="inline-flex items-center text-gray-600 dark:text-gray-300 hover:underline text-sm">
                    Categories
                </a>
                <a href="{{ route('question-bank-tags.index') }}"
                   class="inline-flex items-center text-gray-600 dark:text-gray-300 hover:underline text-sm mr-4">
                    Tags
                </a>
                <a href="{{ route('question-bank.import.form') }}"
                   class="inline-flex items-center bg-yellow-500 hover:bg-yellow-600 text-white text-sm px-4 py-2 rounded">
                    Import AIKEN
                </a>
                <a href="{{ route('question-bank.create') }}"
                   class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded">
                    New Question
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded border border-green-300 bg-green-50 px-4 py-2 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded border border-red-300 bg-red-50 px-4 py-2 text-sm text-red-800">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Filter Bar -->
        <div class="mb-6 bg-white dark:bg-gray-800 p-4 rounded shadow-sm">
            <form action="{{ route('question-bank.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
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

                <div class="flex gap-2 w-full md:w-auto">
                    <button type="submit" class="bg-gray-800 dark:bg-gray-200 dark:text-gray-900 text-white px-4 py-2 rounded text-sm font-medium hover:bg-gray-700 transition">
                        Filter
                    </button>
                    <a href="{{ route('question-bank.index') }}" class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded text-sm font-medium hover:bg-gray-300 transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <form action="{{ route('question-bank.bulk-update') }}" method="POST" id="bulk-action-form">
            @csrf
            
            <!-- Bulk Action Bar -->
            <div id="bulk-bar" class="mb-4 bg-blue-50 dark:bg-blue-900/20 p-3 rounded border border-blue-100 dark:border-blue-800 flex flex-wrap items-center justify-between gap-4 hidden">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-blue-800 dark:text-blue-300">
                        <span id="selected-count">0</span> selected
                    </span>
                </div>
                
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2">
                        <select name="bulk_category_id" class="text-sm border-gray-300 rounded dark:bg-gray-800 dark:text-gray-200">
                            <option value="">Assign Category...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" name="action" value="assign_category" class="bg-blue-600 text-white px-3 py-1.5 rounded text-xs font-bold hover:bg-blue-700">Apply</button>
                    </div>

                    <div class="flex items-center gap-2 border-l pl-3 dark:border-gray-700">
                        <select name="bulk_tag_id" class="text-sm border-gray-300 rounded dark:bg-gray-800 dark:text-gray-200">
                            <option value="">Assign Tag...</option>
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}">#{{ $tag->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" name="action" value="assign_tag" class="bg-gray-700 text-white px-3 py-1.5 rounded text-xs font-bold hover:bg-gray-800">Apply</button>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded shadow-sm divide-y divide-gray-200 dark:divide-gray-700">
                <div class="p-3 bg-gray-50 dark:bg-gray-700 flex items-center gap-4">
                    <input type="checkbox" id="select-all" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="text-xs font-bold text-gray-500 uppercase">Select All</span>
                </div>
                
                @forelse ($questions as $question)
                    <div class="p-4 flex items-start gap-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                        <div class="flex items-center h-5 mt-1">
                            <input type="checkbox" name="question_ids[]" value="{{ $question->id }}" class="question-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </div>
                        
                        <div class="flex-1 min-w-0">
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                ID #{{ $question->id }}
                                @if($question->creator)
                                    • by {{ $question->creator->name }}
                                @endif
                            </div>
                            <div class="mt-1 font-medium text-gray-900 dark:text-gray-100">
                                {{ $question->question_text }}
                            </div>

                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach($question->categories as $category)
                                    <span class="px-2 py-0.5 bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-100 text-xs rounded-full">
                                        {{ $category->name }}
                                    </span>
                                @endforeach
                                @foreach($question->tags as $tag)
                                    <span class="px-2 py-0.5 bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200 text-xs rounded-full">
                                        #{{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex items-center gap-2 sm:ml-4">
                            <a href="{{ route('question-bank.edit', $question) }}"
                               class="inline-flex items-center bg-gray-600 hover:bg-gray-700 text-white text-xs px-3 py-1.5 rounded transition">
                                Edit
                            </a>
                            <button type="button" 
                                    onclick="if(confirm('Delete this question from bank?')) { document.getElementById('delete-form-{{ $question->id }}').submit(); }"
                                    class="inline-flex items-center bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1.5 rounded transition">
                                Delete
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-gray-500 dark:text-gray-400">
                        No questions in bank yet.
                    </div>
                @endforelse
            </div>
        </form>

        @foreach ($questions as $question)
            <form id="delete-form-{{ $question->id }}" action="{{ route('question-bank.destroy', $question) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

        <div class="mt-4">
            {{ $questions->links() }}
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.question-checkbox');
            const bulkBar = document.getElementById('bulk-bar');
            const selectedCount = document.getElementById('selected-count');

            function updateBulkBar() {
                const checkedCount = document.querySelectorAll('.question-checkbox:checked').length;
                selectedCount.textContent = checkedCount;
                if (checkedCount > 0) {
                    bulkBar.classList.remove('hidden');
                } else {
                    bulkBar.classList.add('hidden');
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    checkboxes.forEach(cb => cb.checked = selectAll.checked);
                    updateBulkBar();
                });
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', updateBulkBar);
            });
        });
    </script>
</x-app-layout>
