<x-app-layout>
    <div class="p-6 max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">Question Categories</h1>
            <a href="{{ route('question-bank.index') }}" class="text-blue-600 hover:underline">Back to Bank</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-1">
                <div class="bg-white dark:bg-gray-800 p-4 rounded shadow-sm">
                    <h2 class="text-lg font-medium mb-3">Create Category</h2>
                    <form action="{{ route('question-bank-categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                            <input type="text" name="name" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md shadow-sm" required>
                        </div>
                        <button class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create</button>
                    </form>
                </div>
            </div>

            <div class="md:col-span-2">
                <div class="bg-white dark:bg-gray-800 rounded shadow-sm overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-700">
                                <th class="p-3 border-b dark:border-gray-600">Name</th>
                                <th class="p-3 border-b dark:border-gray-600">Slug</th>
                                <th class="p-3 border-b dark:border-gray-600 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr class="border-b dark:border-gray-700">
                                    <td class="p-3">{{ $category->name }}</td>
                                    <td class="p-3 text-gray-500 text-sm">{{ $category->slug }}</td>
                                    <td class="p-3 text-right">
                                        <form action="{{ route('question-bank-categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
