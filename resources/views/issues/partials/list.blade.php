@foreach($issues as $issue)
    <div class="bg-white p-5 rounded shadow border border-gray-200 hover:shadow-md transition-shadow flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start mb-2">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">{{ $issue->project->name }}</span>
                <span class="px-2 py-0.5 rounded text-xs font-bold uppercase {{ $issue->status === 'closed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">{{ $issue->status }}</span>
            </div>
            <h3 class="font-bold text-lg text-gray-800 mb-1">{{ $issue->title }}</h3>
            <p class="text-gray-500 text-sm line-clamp-2 mb-4">{{ $issue->description ?? 'No description logs documentation supplied.' }}</p>
        </div>
        <div class="flex justify-between items-center pt-3 border-t border-gray-100">
            <span class="text-xs font-medium text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">Priority: {{ $issue->priority }}</span>
            <a href="{{ route('issues.show', $issue) }}" class="text-sm font-bold text-blue-600 hover:underline">View Tracking Dashboard &rarr;</a>
        </div>
    </div>
@endforeach