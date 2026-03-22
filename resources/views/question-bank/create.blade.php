<x-app-layout>
    <div class="p-6 max-w-3xl mx-auto">
        <h1 class="text-2xl font-semibold mb-4">Add Question to Bank</h1>

        @if ($errors->any())
            <div class="mb-4 rounded border border-red-300 bg-red-50 px-4 py-2 text-sm text-red-800">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('question-bank.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Question
                </label>
                <textarea name="question_text"
                          class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md shadow-sm w-full"
                          rows="4">{{ old('question_text') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Options (choose one correct)
                </label>

                @for ($i = 0; $i < 4; $i++)
                    <div class="flex items-center mb-2">
                        <input type="radio"
                               name="correct_option"
                               value="{{ $i }}"
                               class="text-indigo-600 border-gray-300 focus:ring-indigo-500"
                               {{ old('correct_option') == $i ? 'checked' : '' }}>
                        <input type="text"
                               name="options[]"
                               value="{{ old('options.' . $i) }}"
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
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Hold Ctrl (Cmd) to select multiple.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Tags
                    </label>
                    <select name="tags[]" multiple class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md shadow-sm w-full h-32">
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Hold Ctrl (Cmd) to select multiple.</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded">
                    Save to Bank
                </button>

                <a href="{{ route('question-bank.index') }}"
                   class="text-sm text-gray-600 dark:text-gray-300 hover:underline">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>

