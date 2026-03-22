<x-app-layout>
    <div class="p-6 max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold">{{ $survey->title }}</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $survey->description }}</p>
                <div class="mt-2 flex gap-4 text-sm text-gray-500">
                    <span>Duration: {{ $survey->duration_minutes }} mins</span>
                    <span>Status: 
                        @if($survey->is_published)
                            <span class="text-green-600 font-semibold">Published</span>
                        @else
                            <span class="text-yellow-600 font-semibold">Draft</span>
                        @endif
                    </span>
                </div>
            </div>
            <div class="flex gap-2">
                @if(!$survey->is_published)
                    <form action="{{ route('surveys.publish', $survey) }}" method="POST">
                        @csrf
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium">Publish</button>
                    </form>
                @endif
                <a href="{{ route('surveys.index') }}" class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded font-medium">Back</a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 rounded shadow-sm overflow-hidden mb-8">
            <div class="p-4 border-b dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-700">
                <h2 class="text-lg font-semibold">Questions (Snapshot)</h2>
                <div class="text-sm text-gray-500">Total: {{ $survey->questions->count() }}</div>
            </div>
            <div class="divide-y dark:divide-gray-700">
                @forelse($survey->questions as $question)
                    <div class="p-4">
                        <div class="font-medium">Q{{ $loop->iteration }}: {{ $question->question_text }}</div>
                        <ul class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-2">
                            @foreach($question->options as $option)
                                <li class="text-sm p-2 rounded {{ $option->is_correct ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-gray-50 text-gray-600 border border-gray-100' }}">
                                    {{ $option->option_text }}
                                    @if($option->is_correct) <span class="ml-1">✓</span> @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        No snapshot questions yet. (Snapshots are created when you publish from Question Bank).
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded shadow-sm overflow-hidden">
            <div class="p-4 border-b dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-700">
                <h2 class="text-lg font-semibold">Question Bank Items</h2>
                <div class="flex gap-2">
                    <a href="{{ route('surveys.question-bank.index', $survey) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-3 py-1.5 rounded transition">
                        Manage Bank Items
                    </a>
                </div>
            </div>
            <div class="p-4">
                @if($survey->questionBankItems->count() > 0)
                    <div class="text-sm text-gray-600 dark:text-gray-300">
                        Linked from bank: <span class="font-bold">{{ $survey->questionBankItems->count() }}</span> items.
                    </div>
                    <ul class="mt-2 list-disc list-inside text-sm text-gray-500">
                        @foreach($survey->questionBankItems->take(5) as $item)
                            <li>{{ Str::limit($item->question_text, 80) }}</li>
                        @endforeach
                        @if($survey->questionBankItems->count() > 5)
                            <li>... and {{ $survey->questionBankItems->count() - 5 }} more.</li>
                        @endif
                    </ul>
                @else
                    <p class="text-gray-500 text-sm italic">No items linked from the global Question Bank yet.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
