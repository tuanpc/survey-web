<x-app-layout>
    <div class="p-6">
        <form method="POST" action="{{ route('surveys.store') }}">
            @csrf

            <div class="mb-4">
                <label>Title</label>
                <input type="text" name="title" class="border w-full">
            </div>

            <div class="mb-4">
                <label>Description</label>
                <textarea name="description" class="border w-full"></textarea>
            </div>

            <div class="mb-4">
                <label>Start Time</label>
                <input type="datetime-local" name="start_time" class="border w-full">
            </div>

            <div class="mb-4">
                <label>End Time</label>
                <input type="datetime-local" name="end_time" class="border w-full">
            </div>

            <div class="mb-4">
                <label>Duration (minutes)</label>
                <input type="number" name="duration_minutes" class="border w-full">
            </div>

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Save
            </button>
        </form>
    </div>
</x-app-layout>