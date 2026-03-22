<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl mb-4">Import AIKEN</h2>

        <form method="POST"
              action="{{ route('surveys.import.store', $survey) }}">
            @csrf

            <textarea name="aiken_text"
                      class="border w-full h-64"
                      placeholder="Paste AIKEN format here"></textarea>

            <button class="bg-blue-500 text-white px-4 py-2 mt-4 rounded">
                Import
            </button>
        </form>
    </div>
</x-app-layout>