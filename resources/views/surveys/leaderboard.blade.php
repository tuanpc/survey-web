<x-app-layout>
    <div class="p-6">
        <h1 class="text-xl font-bold mb-4">
            Leaderboard – {{ $survey->title }}
        </h1>

        <table class="min-w-full bg-white border">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="px-4 py-2 border">Rank</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">Score</th>
                    <th class="px-4 py-2 border">Submitted At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($submissions as $index => $submission)
                    <tr>
                        <td class="px-4 py-2 border">
                            {{ $index + 1 }}
                        </td>
                        <td class="px-4 py-2 border">
                            {{ $submission->email }}
                        </td>
                        <td class="px-4 py-2 border">
                            {{ $submission->score }}
                        </td>
                        <td class="px-4 py-2 border">
                            {{ $submission->submitted_at }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>