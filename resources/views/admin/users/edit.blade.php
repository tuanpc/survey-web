<x-app-layout>
    <div class="p-6 max-w-xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Manage User Roles</h1>
            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
            <div class="mb-6 border-b pb-4 dark:border-gray-700">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $user->name }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
            </div>

            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Roles</label>
                    <div class="space-y-2">
                        @foreach($roles as $role)
                            <div class="flex items-center">
                                <input id="role_{{ $role->id }}" name="roles[]" value="{{ $role->name }}" type="checkbox"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                    {{ $user->hasRole($role->name) ? 'checked' : '' }}>
                                <label for="role_{{ $role->id }}" class="ml-2 block text-sm text-gray-900 dark:text-gray-100 capitalize">
                                    {{ $role->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-2 text-xs text-gray-500">
                        <strong>Note:</strong> 
                        <ul>
                            <li>- <strong>Admin:</strong> Full access to system.</li>
                            <li>- <strong>Teacher:</strong> Can create surveys and manage question bank.</li>
                            <li>- <strong>Participant:</strong> Can only take exams.</li>
                        </ul>
                    </p>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                        Save Roles
                    </button>
                </div>
            </form>
        </div>

        <!-- Reset Password Section -->
        <div class="mt-8 bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 border border-red-100 dark:border-red-900/30">
            <h3 class="text-lg font-bold text-red-600 dark:text-red-400 mb-4 uppercase text-xs tracking-wider">Reset User Password</h3>
            
            @if (session('success') && request()->isMethod('post'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.users.reset-password', $user) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">New Password</label>
                        <input type="password" name="password" required class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md shadow-sm">
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" onclick="return confirm('Are you sure you want to reset the password for this user?')" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                        Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
