@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded shadow border border-gray-200">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $project->name }}</h1>
                <p class="text-gray-600 mt-2 text-sm max-w-2xl leading-relaxed">
                    {{ $project->description ?? 'No explicit overview documentation supplied for this workspace context.' }}
                </p>
            </div>
            <a href="{{ route('projects.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-700 bg-slate-50 border px-3 py-1.5 rounded transition-all">&larr; Return Ledger</a>
        </div>
        
        <div class="flex flex-wrap gap-4 mt-6 text-xs text-slate-400 font-semibold border-t pt-4 border-dashed">
            <div>Timeline Start Window: <span class="text-slate-700">{{ $project->start_date ?? 'N/A' }}</span></div>
            <div>Target Allocation Deadline: <span class="text-slate-700">{{ $project->deadline ?? 'N/A' }}</span></div>
        </div>
    </div>

    <div>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-700 uppercase tracking-wide text-xs">Issues Scoped to Workspace Matrix</h2>
            <a href="{{ route('issues.create', ['project_id' => $project->id]) }}" class="bg-blue-600 text-white text-xs font-bold px-3 py-2 rounded shadow hover:bg-blue-700 transition-all">+ Add Project Issue</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($project->issues as $issue)
                <div class="bg-white p-5 rounded shadow border border-gray-200 hover:shadow-md transition-shadow flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex flex-wrap gap-1">
                                @forelse($issue->tags as $tag)
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold text-white uppercase tracking-wider" style="background-color: {{ $tag->color ?? '#64748B' }}">
                                        {{ $tag->name }}
                                    </span>
                                @empty
                                    <span class="text-[10px] text-slate-400 italic">No Tags</span>
                                @endforelse
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide {{ $issue->status === 'closed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $issue->status }}
                            </span>
                        </div>
                        <h3 class="font-bold text-base text-gray-800 mb-1">{{ $issue->title }}</h3>
                        <p class="text-gray-500 text-xs line-clamp-2 mb-4">{{ $issue->description ?? 'No documentation text logs summarized.' }}</p>
                    </div>
                    
                    <div class="flex justify-between items-center pt-3 border-t border-slate-50">
                        <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200 uppercase tracking-wider">
                            {{ $issue->priority }} Priority
                        </span>
                        <a href="{{ route('issues.show', $issue) }}" class="text-xs font-bold text-blue-600 hover:underline">
                            Open Tracking Space &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white p-8 rounded shadow border text-center col-span-2 text-slate-400 font-medium text-sm">
                    No active tracked issue tokens allocated to this specific workspace vector index.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection