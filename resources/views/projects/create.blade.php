@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded shadow border border-gray-200">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Initialize New Project</h1>
    
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 p-4 rounded mb-4 text-xs font-bold">
            @foreach ($errors->all() as $error)<div>• {{ $error }}</div>@endforeach
        </div>
    @endif

    <form action="{{ route('projects.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold text-gray-600 uppercase">Project Name</label>
            <input type="text" name="name" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm font-semibold" placeholder="e.g., Internal API Suite" required>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-600 uppercase">Description / Scope Logs</label>
            <textarea name="description" rows="4" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm" placeholder="Provide tracking summary details..."></textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase">Start Date</label>
                <input type="date" name="start_date" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase">Deadline</label>
                <input type="date" name="deadline" class="w-full border p-2.5 rounded mt-1 bg-slate-50 text-sm">
            </div>
        </div>
        <div class="flex gap-2 pt-4">
            <button type="submit" class="bg-blue-600 text-white font-bold px-6 py-2.5 rounded text-sm shadow hover:bg-blue-700 transition-all">Build Project Workspace</button>
            <a href="{{ route('projects.index') }}" class="bg-slate-100 text-slate-600 font-bold px-4 py-2.5 rounded text-sm hover:bg-slate-200 transition-all flex items-center">Cancel</a>
        </div>
    </form>
</div>
@endsection