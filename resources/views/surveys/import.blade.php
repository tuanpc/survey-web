<x-app-layout>
    <div class="p-6 max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">Import AIKEN to: {{ $survey->title }}</h1>
            <a href="{{ route('surveys.show', $survey) }}" class="text-sm text-blue-600 hover:underline">Back to Survey</a>
        </div>

        <div class="mb-4 bg-blue-50 dark:bg-blue-900/30 p-4 rounded text-sm text-blue-800 dark:text-blue-200">
            Questions will be added to the global **Question Bank** and automatically linked to this survey.
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded border border-red-300 bg-red-50 px-4 py-2 text-sm text-red-800">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('surveys.import.store', $survey) }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    AIKEN content
                </label>
                <textarea name="aiken_text"
                          class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md shadow-sm w-full h-64"
                          placeholder="Paste AIKEN format questions here">{{ old('aiken_text') }}</textarea>
            </div>

            <div class="flex items-center gap-2">
                <button
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded shadow-sm">
                    Import to Survey
                </button>

                <a href="{{ route('surveys.show', $survey) }}"
                   class="text-sm text-gray-600 dark:text-gray-300 hover:underline">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
