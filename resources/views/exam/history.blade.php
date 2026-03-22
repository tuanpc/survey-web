<x-app-layout>
    <div class="py-12 px-4 max-w-5xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-black text-gray-900 dark:text-gray-100 tracking-tight uppercase italic">
                My <span class="text-indigo-600">Exam History</span>
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1 font-medium">Review your past survey performances.</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 dark:bg-gray-900/50 text-[10px] font-black uppercase text-gray-400 tracking-widest border-b dark:border-gray-700">
                        <tr>
                            <th class="px-6 py-4">Survey Title</th>
                            <th class="px-6 py-4">Completion Date</th>
                            <th class="px-6 py-4">Score</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($submissions as $sub)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $sub->survey->title ?? 'Deleted Survey' }}</p>
                                    <p class="text-[10px] text-gray-400 font-medium line-clamp-1">{{ Str::limit($sub->survey->description, 100) }}</p>
                                </td>
                                <td class="px-6 py-4 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase">
                                    {{ $sub->submitted_at->format('M d, Y • H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-800">
                                        {{ $sub->score }} PTS
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('exam.result', $sub) }}" class="text-xs font-black text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 uppercase tracking-widest transition-colors">
                                        View Result
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic text-sm">
                                    You haven't participated in any surveys yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
