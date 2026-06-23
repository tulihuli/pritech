@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Projects Managed Ledger</h1>
    <a href="{{ route('projects.create') }}" class="bg-blue-600 text-white font-bold px-4 py-2 text-sm rounded shadow hover:bg-blue-700 transition-all">+ Add New Project</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($projects as $project)
        <div class="bg-white rounded shadow p-6 border border-gray-200 flex flex-col justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $project->name }}</h2>
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $project->description ?? 'No documentation log data summary.' }}</p>
                <div class="text-xs font-semibold text-slate-400 space-y-1 bg-slate-50 p-2.5 rounded border">
                    <div>Start Window: <span class="text-slate-700">{{ $project->start_date ?? 'N/A' }}</span></div>
                    <div>Target Deadline: <span class="text-slate-700">{{ $project->deadline ?? 'N/A' }}</span></div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex justify-between items-center">
                <a href="{{ route('projects.show', $project) }}" class="text-sm font-bold text-blue-600 hover:underline">Issues Log ({{ $project->issues_count }})</a>
                
                @can('update', $project)
                    <div class="flex gap-2">
                        <a href="{{ route('projects.edit', $project) }}" class="text-xs bg-slate-100 hover:bg-slate-200 px-2 py-1 rounded border font-semibold">Modify</a>
                        <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Purge project and all child issue dependencies?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs bg-red-50 hover:bg-red-100 text-red-600 px-2 py-1 rounded border border-red-200 font-semibold">Delete</button>
                        </form>
                    </div>
                @endcan
            </div>
        </div>
    @endforeach
</div>
@endsection