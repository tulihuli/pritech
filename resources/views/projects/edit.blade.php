@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded shadow border border-gray-200">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Modify Workspace Matrix Context</h1>
    
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 p-4 rounded mb-4 text-xs font-bold">
            @foreach ($errors->all() as $error)<div>• {{ $error }}</div>@endforeach
        </div>
    @endif

    <form action="{{ route('projects.update', $project) }}" method="POST" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-xs font-bold text-gray-600 uppercase">Project Title</label>
            <input type="text" name="name" value="{{ old('name', $project->name) }}" class="w-full border p-2.5 rounded mt-1 bg-slate-50 font-semibold text-sm" required>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-600 uppercase">Context Documentation Summary</label>
            <textarea name="description" rows="4" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm">{{ old('description', $project->description) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase">Start Window Date</label>
                <input type="date" name="start_date" value="{{ old('start_date', $project->start_date) }}" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase">Target Deadline</label>
                <input type="date" name="deadline" value="{{ old('deadline', $project->deadline) }}" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm">
            </div>
        </div>
        <div class="flex gap-2 pt-4">
            <button type="submit" class="bg-blue-600 text-white font-bold px-6 py-2.5 rounded text-sm shadow hover:bg-blue-700 transition-all">Persist Configuration Changes</button>
            <a href="{{ route('projects.index') }}" class="bg-slate-100 text-slate-600 font-bold px-4 py-2.5 rounded text-sm hover:bg-slate-200 transition-all flex items-center">Cancel</a>
        </div>
    </form>
</div>
@endsection