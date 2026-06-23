@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded shadow border border-gray-200">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Log Tracking Issue Ticket</h1>
    
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 p-4 rounded mb-4 text-xs font-bold">
            @foreach ($errors->all() as $error)<div>• {{ $error }}</div>@endforeach
        </div>
    @endif

    <form action="{{ route('issues.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold text-gray-600 uppercase">Target Parent Project</label>
            <select name="project_id" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm" required>
                <option value="">-- Select Project Workspace Context --</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-600 uppercase">Issue Title Summary</label>
            <input type="text" name="title" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm font-semibold" placeholder="Summary entry text..." required>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-600 uppercase">Detailed Operational Description</label>
            <textarea name="description" rows="4" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm" placeholder="Provide tracking documentation..."></textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase">Lifecycle Phase State</label>
                <select name="status" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm" required>
                    <option value="open">Open</option>
                    <option value="in_progress">In Progress</option>
                    <option value="closed">Closed</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase">Execution Urgency Priority</label>
                <select name="priority" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm" required>
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-600 uppercase">Target Resolution Due Date</label>
            <input type="date" name="due_date" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm">
        </div>
        <div class="flex gap-2 pt-4">
            <button type="submit" class="bg-blue-600 text-white font-bold px-6 py-2.5 rounded text-sm shadow hover:bg-blue-700 transition-all">Submit Entry Log</button>
            <a href="{{ route('issues.index') }}" class="bg-slate-100 text-slate-600 font-bold px-4 py-2.5 rounded text-sm hover:bg-slate-200 transition-all flex items-center">Cancel</a>
        </div>
    </form>
</div>
@endsection