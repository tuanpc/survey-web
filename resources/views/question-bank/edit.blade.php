<x-app-layout>
    <div class="p-6 max-w-3xl mx-auto">
        <h1 class="text-2xl font-semibold mb-4">Edit Question in Bank</h1>

        @if ($errors->any())
            <div class="mb-4 rounded border border-red-300 bg-red-50 px-4 py-2 text-sm text-red-800">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('question-bank.update', $question_bank) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Question
                </label>
                <textarea name="question_text"
                          class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md shadow-sm w-full"
                          rows="4">{{ old('question_text', $question_bank->question_text) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Options (choose one correct)
                </label>

                @php
                    $currentOptions = $question_bank->options;
                @endphp

                @for ($i = 0; $i < 4; $i++)
                    @php
                        $option = $currentOptions[$i] ?? null;
                    @endphp
                    <div class="flex items-center mb-2">
                        <input type="radio"
                               name="correct_option"
                               value="{{ $i }}"
                               class="text-indigo-600 border-gray-300 focus:ring-indigo-500"
                               {{ (old('correct_option', $option?->is_correct ? $i : -1) == $i) ? 'checked' : '' }}>
                        <input type="text"
                               name="options[]"
                               value="{{ old('options.' . $i, $option?->option_text) }}"
                               class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md shadow-sm w-full ml-2"
                               placeholder="Option {{ $i + 1 }}">
                    </div>
                @endfor
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Categories
                    </label>
                    <select name="categories[]" multiple class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md shadow-sm w-full h-32">
                        @php $selectedCats = $question_bank->categories->pluck('id')->toArray(); @endphp
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ in_array($category->id, $selectedCats) ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Tags
                    </label>
                    <select name="tags[]" multiple class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md shadow-sm w-full h-32">
                        @php $selectedTags = $question_bank->tags->pluck('id')->toArray(); @endphp
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" {{ in_array($tag->id, $selectedTags) ? 'selected' : '' }}>
                                #{{ $tag->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">
                    Update Question
                </button>

                <a href="{{ route('question-bank.index') }}"
                   class="text-sm text-gray-600 dark:text-gray-300 hover:underline">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
