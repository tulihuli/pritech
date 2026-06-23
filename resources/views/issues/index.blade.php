@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow border mb-6">
    <div class="flex flex-col md:flex-row gap-4 items-end justify-between">
        <div class="w-full md:w-1/3">
            <label class="text-xs font-bold text-gray-500 uppercase">Interactive Filter Engine Search</label>
            <input type="text" id="debounce-search-input" placeholder="Search parameters..." class="w-full border p-2 rounded mt-1 bg-slate-50 text-sm">
        </div>
        
        <div class="flex flex-wrap gap-3 w-full md:w-auto">
            <select id="filter-status" onchange="triggerDynamicReload()" class="border p-2 rounded bg-slate-50 text-sm">
                <option value="">All Status Lifecycle Phases</option>
                <option value="open">Open</option>
                <option value="in_progress">In Progress</option>
                <option value="closed">Closed</option>
            </select>

            <select id="filter-priority" onchange="triggerDynamicReload()" class="border p-2 rounded bg-slate-50 text-sm">
                <option value="">All Urgency Priorities</option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select>

            <select id="filter-tag" onchange="triggerDynamicReload()" class="border p-2 rounded bg-slate-50 text-sm">
                <option value="">All Taxonomy Classifications</option>
                @foreach($tags as $tag)
                    <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                @endforeach
            </select>
            
            <a href="{{ route('issues.create') }}" class="bg-blue-600 text-white px-4 py-2 text-sm font-bold rounded shadow hover:bg-blue-700 transition-all">+ Log Issue</a>
        </div>
    </div>
</div>

<div id="issues-board-wrapper" class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @include('issues.partials.list', ['issues' => $issues])
</div>

<script>
    let debounceTimer;
    const input = document.getElementById('debounce-search-input');

    input.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => { triggerDynamicReload(); }, 300); // 300ms execution gateway delay threshold
    });

    async function triggerDynamicReload() {
        const search = input.value;
        const status = document.getElementById('filter-status').value;
        const priority = document.getElementById('filter-priority').value;
        const tag = document.getElementById('filter-tag').value;

        const params = new URLSearchParams({ search, status, priority, tag });
        const res = await fetch(`/issues?${params.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        });
        
        if (res.ok) {
            const data = await res.json();
            const container = document.getElementById('issues-board-wrapper');
            
            if (data.issues.length === 0) {
                container.innerHTML = `<div class="bg-white p-6 rounded shadow border text-center col-span-2 text-slate-400 font-medium text-sm">No matched transaction entries registered matching tracking parameters.</div>`;
                return;
            }

            container.innerHTML = data.issues.map(issue => `
                <div class="bg-white p-5 rounded shadow border border-gray-200 hover:shadow-md transition-shadow flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">${issue.project ? issue.project.name : 'Unassigned Global Log'}</span>
                            <span class="px-2 py-0.5 rounded text-xs font-bold uppercase ${issue.status === 'closed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'}">${issue.status}</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-800 mb-1">${issue.title}</h3>
                        <p class="text-gray-500 text-sm line-clamp-2 mb-4">${issue.description ?? 'No tracking description summary logs provided.'}</p>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                        <span class="text-xs font-medium text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">Priority: ${issue.priority}</span>
                        <a href="/issues/${issue.id}" class="text-sm font-bold text-blue-600 hover:underline">View Tracking Dashboard &rarr;</a>
                    </div>
                </div>
            `).join('');
        }
    }
</script>
@endsection