<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl mb-4">Add Question</h2>

        <form method="POST"
              action="{{ route('surveys.questions.store', $survey) }}">
            @csrf

            <div class="mb-4">
                <label>Question</label>
                <textarea name="question_text" class="border w-full"></textarea>
            </div>

            <div class="mb-4">
                <label>Options</label>

                @for($i = 0; $i < 4; $i++)
                    <div class="flex items-center mb-2">
                        <input type="radio" name="correct_option"
                               value="{{ $i }}">
                        <input type="text" name="options[]"
                               class="border w-full ml-2"
                               placeholder="Option {{ $i+1 }}">
                    </div>
                @endfor
            </div>

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Save Question
            </button>
        </form>
    </div>
</x-app-layout>